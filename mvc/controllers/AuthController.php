<?php

declare(strict_types=1);


namespace controllers;

use core\Controller;
use core\Session;
use models\Customer;

class AuthController extends Controller
{
    public function login(): void
    {
        $this->data = $this->request->isPost() ? $this->request->getBody() : [];

        $this->customer = new Customer();
        $this->customer->set('email', $this->data['email'] ?? '');
        $this->customer->set('password', $this->data['password'] ?? '');
        $isAuthenticated = $this->customer->validateLogin()?->authenticate();

        if ($isAuthenticated) {
            $_SESSION['user_id'] = $isAuthenticated->id;
            $_SESSION['is_authenticated'] = true;
            Session::regenerate();
            $this->response->redirect('/my-account');
            exit;
        } else {
            $this->render([
                'page' => 'home',
                'customer' => $customer
            ]);
        }
    }

    public function logout(): void
    {
        Session::logout();
    }
}
