<?php

declare(strict_types=1);


function escape(string $string): string
{
    return htmlspecialchars($string);
}


function generatePassword(int $length = 12, bool $includeSymbols = false): string
{
    if ($length < 8) {
        return false;
    }
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    if ($includeSymbols) {
        $characters .= '!?~_@#$%^&*-+=<>[]{}()';
    }
    $charactersLength = mb_strlen($characters, 'UTF-8');
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $n = random_int(0, $charactersLength - 1);
        $password .= $characters[$n];
    }
    return $password;
}
