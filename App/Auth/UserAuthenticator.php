<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

class UserAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $users = User::getAll('`email` = ?', [trim($username)]);
        $user = $users[0] ?? null;

        if ($user !== null && $user->getPassword() !== null && password_verify($password, $user->getPassword())) {
            return $user;
        }

        return null;
    }
}