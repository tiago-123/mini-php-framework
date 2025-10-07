<?php

declare(strict_types=1);

namespace core;

class Router
{
    private HttpRequest $request;
    private HttpResponse $response;
    private array $routes;

    public function __construct()
    {
        $this->request = new HttpRequest();
        $this->response = new HttpResponse();

        $this->setRoute('/', 'HomeController', 'index');
        $this->setRoute('/register', 'HomeController', 'register');
        $this->setRoute('/login', 'AuthController', 'login');
        $this->setRoute('/logout', 'AuthController', 'logout');
        $this->setRoute('/my-account', 'MyAccountController', 'dashboard');
        $this->setRoute('/my-account/edit', 'MyAccountController', 'edit');
        $this->setRoute('/search', 'AppController', 'search');
        $this->setRoute('/action', 'AppController', 'action');
        $this->setRoute('/deletePost', 'AppController', 'deletePost');
        

        $this->run();
    }

    private function setRoute(string $path, string $controller, string $action): void
    {
        $this->routes[] = [
            'path' => $path,
            'controller' => $controller,
            'action' => $action
        ];
    }

    private function run()
    {
        $url = $this->request->getURL();
        foreach ($this->routes as $route) {
            if ($url === $route['path']) {
                $controllerClass = 'controllers\\' . $route['controller'];
                $controller = new $controllerClass($this->request, $this->response);
                $action = $route['action'];
                return $controller->$action();
            }
        }
        $controller = new \controllers\NotFoundController($this->request, $this->response);
        return $controller->notFound();
    }
}
