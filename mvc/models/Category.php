<?php

declare(strict_types=1);


namespace models;

use core\Model;
use PDO;


class Category extends Model
{
    private string $table_name = 'categories';

    public int $id;
    public int $parentId; //nullable
    public string $slug;
    public string $name;
    public string $description;
    public string $image;

    public function getAll(): array
    {
        $query = 'SELECT * FROM ' . $this->table_name . ' ORDER BY name ASC';
        $statement = $this->database->prepare($query);
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_OBJ);
    }

    // Retrieves all categories ordered by parent ID and name, grouped by parent ID.
    public function getAllGroupedByParent(): array
    {
        $query = "SELECT * FROM {$this->table_name} ORDER BY parent_id ASC, name ASC";
        $statement = $this->database->prepare($query);
        $statement->execute();
        $result = $statement->fetchAll(PDO::FETCH_OBJ);
        $grouped = [];
        foreach ($result as $category) {
            if (!isset($grouped[$category->parent_id])) {
                $grouped[$category->id] = []; // Initialize the array for this parent ID
            }
            $grouped[$category->parent_id][] = $category;
        }
        return $grouped;
    }
}
