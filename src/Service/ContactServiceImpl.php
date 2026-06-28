<?php

namespace App\Service;

use App\Repository\ContactRepository;
use App\Model\Contact;
use Exception;

/**
 * ContactServiceImpl
 * Implementasi ContactService untuk memanipulasi data kontak lewat repository
 */
class ContactServiceImpl implements ContactService
{
    private ContactRepository $contactRepository;

    public function __construct(ContactRepository $contactRepository) {
        $this->contactRepository = $contactRepository;
    }

    public function getAll(int $user_id): ?array
    {
        return $this->contactRepository->findAll($user_id);
    }
    public function getById(int $id, int $user_id): ?Contact
    {
        return $this->contactRepository->findById($id, $user_id);
    }

    public function create(string $name, string $number, string $bio, int $user_id): int
    {
        return $this->contactRepository->save($name, $number, $bio, $user_id);
    }

    public function update(Contact $contact): void
    {
        $this->contactRepository->update($contact);
    }

    public function delete(int $id, int $user_id): void
    {
        $this->contactRepository->delete($id, $user_id);
    }
}