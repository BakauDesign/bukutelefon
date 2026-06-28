<?php

namespace App\Service;

use App\Model\User;

/**
 * Interface UserService
 * Kontrak standar untuk fungsi-fungsi database user
 */
interface UserService
{
    public function verify(string $username, string $password): ?user;

    public function create(string $username, string $fullname, string $password): ?User;

    public function logout(): void;
}
