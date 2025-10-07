<?php

declare(strict_types=1);


namespace models;

use core\Model;
use PDO;


class ProductAttribute extends Model
{
    private string $tableName = 'product_attributes';

    public int $id;
    public string $slug;
    public string $name;
    public string $description;
    public string $image;
    public string $group;
    public array $options;
}
