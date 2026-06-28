<?php

namespace App\Repository;

interface AvatarRepository
{
    /**
     * Menyimpan filePath avatar kontak
     * @param int $id
     * @param int $user_id
     * @param string $filePath
     * @return void
     */
    public function save(int $id, int $user_id, string $tempFilePath, string $filePath): void;

    /**
     * Menghapus filePath avatar kontak
     * @param int $id
     * @param int $user_id
     * @return void
     */
    public function delete(int $id, int $user_id): void;
}