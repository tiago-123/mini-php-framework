<?php

declare(strict_types=1);


namespace controllers;

use core\Controller;


class NotFoundController extends Controller
{
    public function notFound()
    {
        $this->render([
            'page' => '404'
        ]);
    }
}
