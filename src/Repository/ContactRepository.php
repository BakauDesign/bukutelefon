<?php

namespace App\Repository;

use App\Model\Contact;

/**
 * Interface Contact Repository
 * Menyediakan kontrak fungsi-fungsi standar untuk memanipulasi data kontak
 */
interface ContactRepository {

    /**
     * Mengembalikan kumpulan kontak berdasarkan id pengguna
     * @return array|null
     */
    public function findAll(int $user_id): ?array;

    /**
     * Mengembalikan kontak berdasarkan id dan id pengguna
     * @param int $id
     * @param int $user_id
     * @return ?Contact
     */
    public function findById(int $id, int $user_id): ?Contact;

    /**
     * Menyimpan kontak milik pengguna
     * @param string $name nama kontak
     * @param string $number nomor kontak
     * @param string $bio bio kontak
     * @param int $user_id id pengguna
     * @return void
     */
    public function save(string $name, string $number, string $bio, int $user_id): int;
    
    /**
     * Memperbarui kontak milik pengguna
     * @param Contact $contact data kontak
     * @return void
     */
    public function update(Contact $contact): void;

    /**
     * Menghapus kontak milik pengguna berdasarkan id
     * @param int $id id kontak
     * @param int $user_id id pengguna
     * @return void
     */
    public function delete(int $id, int $user_id): void;
}