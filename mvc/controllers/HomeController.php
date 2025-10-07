<?php

declare(strict_types=1);


namespace controllers;

use core\Controller;
use models\User;


class HomeController extends Controller
{
    public function index()
    {
        $this->render([
            'page' => 'home'
        ]);
    }

    public function register()
    {
        if (!empty($_POST)) {
            $user = new User();
            $user->set('name', $_POST['name'] ?? '');
            $user->set('email', $_POST['email'] ?? '');
            $user->set('password', $_POST['password'] ?? '');
            $user->set('confirmPassword', $_POST['confirmPassword'] ?? '');

            if ($user->validateRegister()?->save()) {
                $this->render([
                    'page' => 'register_success'
                ]);
            } else {
                $this->render([
                    'page' => 'register',
                    'userData' => $user,
                ]);
            }
        }
        $this->render([
            'page' => 'register'
        ]);
    }
}
