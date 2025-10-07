<?php

declare(strict_types=1);

namespace core;

trait Routes
{
    protected array $routes = [];

    public function setRoute(string $path, string $controller, string $action): void
    {
        $this->routes[] = [
            'path' => $path,
            'controller' => $controller,
            'action' => $action
        ];
    }
}
