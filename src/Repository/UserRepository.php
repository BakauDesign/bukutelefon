<?php

namespace App\Repository;

use App\Model\User;

/**
 * Interface User Repository
 * Menyediakan kontrak fungsi-fungsi standar untuk memanipulasi data user
 */
interface UserRepository
{
    /**
     * Mengembalikan user berdasarkan username
     * @return array|null
     */
    public function findByUsername(string $username): ?User;

    /**
     * Menyimpan data user
     * @param string $username nama pengguna
     * @param string $fullname nama lengkap
     * @param string $password hash password
     * @return string
     */
    public function save(string $username, string $fullname, string $password): string;
}