<?php

declare(strict_types=1);

namespace controllers;

use core\Controller;
use core\Session;
use models\Customer;

class MyAccountController extends Controller
{
    public function dashboard(): void
    {
        Session::confirmAuthentication();

        $this->customer = new Customer();
        $this->customer->set('id', $_SESSION['user_id']);
        $this->customer->findUserBy('id');

        $this->render([
            'page' => 'my-account'
        ]);
    }

    public function edit(): void
    {
        Session::confirmAuthentication();

        $this->customer = new Customer();
        $this->customer->set('id', $_SESSION['user_id']);
        $this->customer->findUserBy('id');

        if ($this->request->isPost()) {
            $data = $this->request->getBody();
            foreach ($data as $key => $value) {
                if (!empty($value)) {
                    $this->customer->set($key, $value);
                }
            }
            $this->customer->updateInfo();
        }

        $this->render([
            'page' => 'my-account'
        ]);
    }
}
