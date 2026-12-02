<?php

namespace App\Controllers;

use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AuthController extends BaseController
{
    public function index(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        return $this->redirect($this->url('auth.login'));
    }

    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $email = '';
        $message = null;

        if ($request->isPost()) {
            $email = trim((string) $request->post('email'));
            $password = (string) $request->post('password');

            $logged = $this->app->getAuthenticator()->login($email, $password);

            if ($logged) {
                session_regenerate_id(true);

                $session = $this->app->getSession();
                $returnUrl = $session->get('returnUrl');
                $session->remove('returnUrl');

                return $this->redirect($returnUrl ?? $this->url('home.index'));
            }

            $message = 'Nesprávny e-mail alebo heslo.';
        }

        return $this->html(compact('email', 'message'));
    }

    public function logout(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('home.index'));
        }

        $this->app->getAuthenticator()->logout();

        if (session_status() === PHP_SESSION_ACTIVE) {
            $this->app->getSession()->destroy();
        }

        return $this->redirect($this->url('home.index'));
    }

    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $name = '';
        $email = '';
        $errors = [];

        if ($request->isPost()) {
            $name = trim((string) $request->post('name'));
            $email = trim((string) $request->post('email'));
            $password = (string) $request->post('password');
            $passwordConfirm = (string) $request->post('password_confirm');

            if ($name === '' || mb_strlen($name) < 2) {
                $errors[] = 'Meno musí mať aspoň 2 znaky.';
            }

            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Zadajte platnú e-mailovú adresu.';
            } elseif (!empty(User::getAll('`email` = ?', [$email]))) {
                $errors[] = 'Používateľ s týmto e-mailom už existuje.';
            }

            if (mb_strlen($password) < 6) {
                $errors[] = 'Heslo musí mať aspoň 6 znakov.';
            } elseif ($password !== $passwordConfirm) {
                $errors[] = 'Heslá sa nezhodujú.';
            }

            if (empty($errors)) {
                $user = new User();
                $user->setName($name);
                $user->setEmail($email);
                $user->setPassword(password_hash($password, PASSWORD_DEFAULT));
                $user->setRole('user');
                $user->save();

                return $this->redirect($this->url('auth.login'));
            }
        }

        return $this->html(compact('name', 'email', 'errors'));
    }
}