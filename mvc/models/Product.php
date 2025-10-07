<?php

declare(strict_types=1);


namespace models;

use core\Model;
use PDO;


class Product extends Model
{
    private string $table_name = 'products';

    private int $id;
    private string $name;
    private string $description;
    private string $sku;
    private array $categories;
    private array $attributes;
    private array $images;
    private float $price;
    private float $salePrice;
    private int $quantity;
    private bool $isActive;
    private bool $isFeatured;
    private int $totalSold;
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

    public function getAll(): array
    {
        $query = 'SELECT * FROM :table_name ORDER BY name ASC';
        $statement = $this->database->prepare($query);
        $statement->bindValue(':table_name', $this->table_name, PDO::PARAM_STR);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_OBJ);
    }

    public function getById(int $id): ?object
    {
        $query = 'SELECT * FROM products WHERE id = :id';
        $statement = $this->database->prepare($query);
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetch(PDO::FETCH_OBJ) ?: null;
    }

    public function isOnSale(): bool
    {
        return !empty($this->salePrice) && $this->salePrice < $this->price;
    }

}
