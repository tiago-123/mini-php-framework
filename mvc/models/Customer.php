<?php

declare(strict_types=1);


namespace models;

use core\Model;
use PDO;


class Customer extends Model
{
    private string $tableName = 'customers';

    private int     $id;
    private string  $firstName;
    private string  $lastName;
    private string  $email;
    private string $password;
    private string $confirmPassword;
    private string  $cpf;
    private Address $address;
    private string  $phone;
    private string  $createdAt;
    private string  $updatedAt;
    private string  $lastActiveAt;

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
        $query = 'INSERT INTO customers (first_name, email, password) VALUES (:first_name, :email, :password)';
        $statement = $this->database->prepare($query);
        $statement->bindValue(':first_name', $this->firstName);
        $statement->bindValue(':email', $this->email);
        $statement->bindValue(':password', password_hash($this->password, PASSWORD_DEFAULT));
        return $statement->execute(); // Returns true on success or false on failure.
    }

    private function validate(array $rules): ?object
    {
        $this->errors = [];
        foreach ($rules as $property => $rules) {
            $value = $this->{$property};
            foreach ($rules as $rule) {
                $error = match (true) {
                    $rule === 'required' && empty($value) => 'This field is required',
                    $rule === 'validEmail' && !filter_var($value, FILTER_VALIDATE_EMAIL) => 'Please enter a valid email address',
                    $rule === 'unique' && !empty($this->findUserBy($property)) => "This {$property} is already used",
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

    public function validateRegistration()
    {
        $rules = array(
            'name' => ['required', ['min' => 3]],
            'email' => ['required', 'validEmail', 'unique'],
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

    public function authenticate(): false|object
    {
        $customer = $this->findUserBy('email');
        if (!$customer) {
            $this->errors['email'][] = 'This email is not registered yet';
            return false;
        }
        if (!password_verify($this->password, $customer->password)) {
            $this->errors['password'][] = 'Password is incorrect';
            return false;
        }
        return $customer;
    }

    public function findUserBy(string $property): ?object
    {
        $query = "SELECT * FROM {$this->tableName} WHERE :column = :value";
        $statement = $this->database->prepare($query);
        $statement->bindValue(':column', $property);
        $statement->bindValue(':value', $this->{$property});
        $statement->execute();
        return $statement->fetch(PDO::FETCH_OBJ) ?: null;
        /**
         * For consideration:
         * Implement logic to fetchAll and check if the property exists multiple times. If yes, log a warning with the info.
         */
    }
}
