<?php

declare(strict_types=1);

namespace core;

class HttpResponse
{
    public function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    public function setStatusCode(int $code): void
    {
        http_response_code($code);
    }

    public function sendHeaders(array $headers): void
    {
        foreach ($headers as $header) {
            header($header);
        }
    }

    public function sendJson(array $data): void
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
