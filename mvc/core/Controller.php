<?php

declare(strict_types=1);

namespace core;

use models\Customer;
use models\Product;

abstract class Controller
{
    protected HttpRequest $request;
    protected HttpResponse $response;

    public function __construct(HttpRequest $request, HttpResponse $response)
    {
        $this->request = $request;
        $this->response = $response;
    }

    protected string $layout = 'default';
    protected string $page = '404';
    protected ?Customer $customer = null;
    protected ?Product $product = null;
    protected array $searchResult = [];
    protected array $data = [];

    protected function render(array $params)
    {
        foreach ($params as $key => $value) {
            $this->$key = $value;
        }
        require_once ROOT_DIR . "/mvc/views/layouts/{$this->layout}.layout.php";
    }

    protected function content()
    {
        require_once ROOT_DIR . "/mvc/views/pages/{$this->page}.view.php";
    }
}
