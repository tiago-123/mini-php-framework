<?php

declare(strict_types=1);


namespace models;

use core\Model;
use PDO;


class User extends Model
{
    private int $id;
    private string $name;
    private string $email;
    private string $password;
    private string $confirmPassword;
    private string $searchTerm;


    public function set(string $property, mixed $value): void
    {
        $this->$property = $value;
    }

    public function get(string $property): mixed
    {
        return $this->$property;
    }

    public function save(): bool
    {
        $query = 'INSERT INTO users (name, email, password) VALUES (:name, :email, :password)';
        $statement = $this->database->prepare($query);
        $statement->bindValue(':name', $this->name);
        $statement->bindValue(':email', $this->email);
        $statement->bindValue(':password', password_hash($this->password, PASSWORD_DEFAULT));
        return $statement->execute(); //Returns true on success or false on failure.
    }

    protected function validate(array $rules): null|object
    {
        $this->errors = [];
        foreach ($rules as $property => $rules) {
            $value = $this->$property;
            foreach ($rules as $rule) {
                $error = match (true) {
                    $rule === 'required' && empty($value) => 'This field is required',
                    $rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL) => 'Please enter a valid email address',
                    $rule === 'unique' && !empty($this->findUserByEmail()) => 'This email address is already used',
                    isset($rule['min']) && strlen($value) < $rule['min'] => "Minimum length is {$rule['min']} characters",
                    isset($rule['max']) && strlen($value) > $rule['max'] => "Maximum length is {$rule['max']} characters",
                    isset($rule['match']) && $value !== $this->get($rule['match']) => ucfirst($rule['match']) . ' does not match',
                    default => false
                };
                if ($error) {
                    $this->errors[$property][] = $error;
                }
            }
        }
        return empty($this->errors) ? $this : null;
    }

    public function validateRegister()
    {
        $rules = array(
            'name' => ['required', ['min' => 3]],
            'email' => ['required', 'email', 'unique'],
            'password' => ['required', ['min' => 6]],
            'confirmPassword' => ['required', ['match' => 'password']],
        );
        return $this->validate($rules);
    }

    public function validateLogin()
    {
        $rules = [
            'email' => ['required', 'email'],
            'password' => ['required'],
        ];
        return $this->validate($rules);
    }

    public function validateSearchInput()
    {
        $rules = [
            'searchTerm' => ['required']
        ];
        return $this->validate($rules);
    }

    public function authenticate(): false|object
    {
        $user = $this->findUserByEmail();
        if (!$user) {
            $this->errors['email'][] = 'This email is not registered yet';
            return false;
        }
        if (!password_verify($this->password, $user->password)) {
            $this->errors['password'][] = 'Password is incorrect';
            return false;
        }
        return $user;
    }

    protected function findUserByEmail(): false|object
    {
        $query = 'SELECT * FROM users WHERE email = :email';
        $statement = $this->database->prepare($query);
        $statement->bindValue(':email', $this->email);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_OBJ);
    }

    public function findUserByName(): false|array
    {
        $query = 'SELECT
                    users.id,
                    users.name,
                    (SELECT count(*) FROM followers WHERE user_id = :userID AND following_user_id = users.id) as is_following,
                    strict_word_similarity(:searchTerm, users.name) AS score
                  FROM users
                  WHERE
                    :userID != users.id
                    AND strict_word_similarity(:searchTerm, users.name) > 0.25
                  ORDER BY score DESC';
        $statement = $this->database->prepare($query);
        $statement->bindValue(':searchTerm', $this->searchTerm);
        $statement->bindValue(':userID', $this->id);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_OBJ);
    }

    public function getUserInfo(): object
    {
        $query = "SELECT users.name
                  FROM users
                  WHERE users.id = :user_id";
        $statement = $this->database->prepare($query);
        $statement->bindValue(':user_id', $this->id);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_OBJ);
    }

    public function getUserPostsTotal(): object
    {
        $query = "SELECT count(*) AS total_posts_published
                  FROM posts
                  WHERE posts.user_id = :user_id";
        $statement = $this->database->prepare($query);
        $statement->bindValue(':user_id', $this->id);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_OBJ);
    }

    /**
     * Get the total number of users that follow the current user.
     */
    public function getTotalFollowers(): object
    {
        $query = "SELECT count(*) AS total_followers
                  FROM followers
                  WHERE followers.following_user_id = :user_id";
        $statement = $this->database->prepare($query);
        $statement->bindValue(':user_id', $this->id);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_OBJ);
    }

    /**
     * Get the total number of users that the current user follows.
     */
    public function getTotalFollowings(): object
    {
        $query = "SELECT count(*) AS total_followings
                  FROM followers
                  WHERE followers.user_id = :user_id";
        $statement = $this->database->prepare($query);
        $statement->bindValue(':user_id', $this->id);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_OBJ);
    }

    public function follow(int $followingUserID)
    {
        $query = 'INSERT INTO followers (user_id, following_user_id) VALUES (:user_id, :following_user_id)';
        $statement = $this->database->prepare($query);
        $statement->bindValue(':user_id', $this->id);
        $statement->bindValue(':following_user_id', $followingUserID);
        return $statement->execute();
    }

    public function unfollow(int $followingUserID)
    {
        $query = 'DELETE FROM followers WHERE user_id = :user_id AND following_user_id = :following_user_id';
        $statement = $this->database->prepare($query);
        $statement->bindValue(':user_id', $this->id);
        $statement->bindValue(':following_user_id', $followingUserID);
        return $statement->execute();
    }

    public function deletePost(int $postID)
    {
        $query = 'DELETE FROM posts WHERE id = :post_id AND user_id = :user_id';
        $statement = $this->database->prepare($query);
        $statement->bindValue(':post_id', $postID);
        $statement->bindValue(':user_id', $this->id);
        return $statement->execute();
    }
}
