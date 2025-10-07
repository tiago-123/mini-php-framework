<?php

declare(strict_types=1);


namespace models;

use core\Model;
use PDO;


class Post extends Model
{
    private int $id;
    private int $userID;
    private string $post;
    private string $createdAt;
    private string $updatedAt;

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
        $query = 'INSERT INTO posts (user_id, post) VALUES (:user_id, :post)';
        $statement = $this->database->prepare($query);
        $statement->bindValue(':user_id', $this->userID);
        $statement->bindValue(':post', $this->post);
        return $statement->execute(); //Returns true on success or false on failure.
    }

    public function validate(): null|object
    {
        $this->errors = [];
        if (!$this->userID) {
            return null;
        }
        if (empty($this->post)) {
            $this->errors['post'][] = 'You must write something to publish';
        }
        return empty($this->errors) ? $this : null;
    }

    public function getPostsForTimeline(int $currentPage = 1, int $limit = 10): array
    {
        $result = [
            'posts' => $this->getAllPosts($currentPage, $limit),
            'current_page' => $currentPage,
            'pagination' => $limit,
            'total_posts_count' => $this->countPostsForTimeline()
        ];

        return $result;
    }

    public function getAllPosts(int $currentPage = 1, int $limit = 10): array
    {
        $offset = ($currentPage - 1) * $limit;

        $query = "SELECT
                      posts.id,
                      posts.user_id,
                      posts.post,
                      to_char(posts.created_at, 'DD/MM/YYYY HH24:MI') as created_at,
                      users.name
                  FROM posts
                  LEFT JOIN users ON (posts.user_id = users.id)
                  WHERE
                    user_id = :user_id
                    OR posts.user_id IN (SELECT following_user_id FROM followers WHERE user_id = :user_id)
                  ORDER BY posts.created_at DESC
                  LIMIT :limit OFFSET :offset";
        $statement = $this->database->prepare($query);
        $statement->bindValue(':user_id', $this->userID);
        $statement->bindValue(':limit', $limit);
        $statement->bindValue(':offset', $offset);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countPostsForTimeline(): int
    {
        $query = "SELECT count(*)
                  FROM posts
                  LEFT JOIN users ON (posts.user_id = users.id)
                  WHERE
                    user_id = :user_id
                    OR posts.user_id IN (SELECT following_user_id FROM followers WHERE user_id = :user_id)";
        $statement = $this->database->prepare($query);
        $statement->bindValue(':user_id', $this->userID);
        $statement->execute();
        return $statement->fetchColumn(); // Returns the count result as int value.
    }
}
