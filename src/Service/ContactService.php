<?php

namespace App\Service;

use App\Model\Contact;

/**
 * Interface ContactService
 * Kontrak standar untuk fungsi-fungsi database contact
 */
interface ContactService {
    public function getAll(int $user_id): ?array;
    public function getById(int $id, int $user_id): ?Contact;
    public function create(string $name, string $number, string $bio, int $user_id): int;
    public function update(Contact $contact): void;
    public function delete(int $id, int $user_id): void;
}