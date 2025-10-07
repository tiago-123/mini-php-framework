<?php

declare(strict_types=1);


namespace models;

use core\Model;
use PDO;


class Address extends Model
{
    private int        $id;
    private int        $customerId;
    private string     $address;
    private int|string $number;
    private string     $complement;
    private string     $neighborhood;
    private string     $city;
    private string     $state;
    private int        $postcode;
    private string     $createdAt;
    private string     $updatedAt;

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
        $query = 'INSERT INTO addresses (customer_id, address, number, complement, neighborhood, city, state, postcode) VALUES (:customer_id, :address, :number, :complement, :neighborhood, :city, :state, :postcode)';
        $statement = $this->database->prepare($query);
        $statement->bindValue(':customer_id', $this->customerId);
        $statement->bindValue(':address', $this->address);
        $statement->bindValue(':number', $this->number);
        $statement->bindValue(':complement', $this->complement);
        $statement->bindValue(':neighborhood', $this->neighborhood);
        $statement->bindValue(':city', $this->city);
        $statement->bindValue(':state', $this->state);
        $statement->bindValue(':postcode', $this->postcode);
        return $statement->execute(); //Returns true on success or false on failure.
    }

    public function findByCustomerId(): ?array
    {
        $query = 'SELECT * FROM addresses WHERE customer_id = :customer_id';
        $statement = $this->database->prepare($query);
        $statement->bindValue(':customer_id', $this->customerId);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_OBJ) ?: null;
    }
}
