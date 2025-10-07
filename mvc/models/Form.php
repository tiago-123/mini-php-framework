<?php

declare(strict_types=1);


namespace models;

use core\Model;


class Form extends Model
{
    private ?object $formData;

    public function start(?object $formData, string $action = '', string $method = 'post'): void
    {
        $this->formData = $formData;
        echo "<form action='{$action}' method='{$method}' novalidate>";
    }

    public function field(string $label, string $type, string $attribute): void
    {
        $value = $this->formData?->get($attribute) ?? '';
        $errorMessage = $this->formData?->get('errors')[$attribute][0] ?? ''; //Get the first error message from the errors array if it exists, or assign empty if not.
        $isInvalid = empty($errorMessage) ? '' : 'is-invalid';
        echo "
            <div class='form-floating'>
                <input type='{$type}' name='{$attribute}' id='{$attribute}' value='{$value}' class='form-control {$isInvalid}' placeholder='{$label}'>
                <label for='{$attribute}'>{$label}</label>
                <div class='invalid-feedback'>
                    {$errorMessage}
                </div>
            </div>
        ";
    }

    public function textarea(string $label, string $attribute): void
    {
        $value = $this->formData?->get($attribute) ?? '';
        $errorMessage = $this->formData?->get('errors')[$attribute][0] ?? ''; //Get the first error message from the errors array if it exists, or assign empty if not.
        $isInvalid = empty($errorMessage) ? '' : 'is-invalid';
        echo "
            <div class='form-floating mb-3'>
                <textarea name='{$attribute}' id='{$attribute}' value='{$value}' class='form-control {$isInvalid}' placeholder='{$label}'></textarea>
                <label for='{$attribute}'>{$label}</label>
                <div class='invalid-feedback'>
                    {$errorMessage}
                </div>
            </div>
        ";
    }

    public function end(): void
    {
        echo '</form>';
    }
}
