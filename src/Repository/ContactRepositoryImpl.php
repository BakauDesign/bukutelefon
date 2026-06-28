<?php

namespace App\Repository;

use App\Model\Contact;
use PDO;

class ContactRepositoryImpl implements ContactRepository
{
    private PDO $connection;

    public function __construct(PDO $connection) {
        $this->connection = $connection;
    }

    public function findAll(int $user_id): ?array
    {
        try {
            $results = [];
            
            $statement = $this->connection->prepare("SELECT * FROM contacts WHERE user_id = ?");

            $statement->execute([$user_id]);

            foreach($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $contact = new Contact();
                $contact->setId($row['id']);
                $contact->setName($row['name']);
                $contact->setAvatarPath($row['avatar_path'] ?? '');
                $contact->setBio($row['bio']);
                $contact->setNumber($row['number']);

                $results[] = $contact;
            }
            return $results;
        } finally {
            $statement->closeCursor();
        }   
    }
    public function findById(int $id, int $user_id): ?Contact
    {
        try {
            $statement = $this->connection->prepare("SELECT * FROM contacts WHERE id = ? AND user_id = ?");

            $statement->execute([$id, $user_id]);

            $statement->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, Contact::class);
            $result = $statement->fetch();

            return $result !== false ? $result : null;
        } finally {
            $statement->closeCursor();
        }   
    }

    public function save(string $name, string $number, string $bio, int $user_id): int
    {
        try {
            $statement = $this->connection->prepare("INSERT INTO contacts (name, number, bio, user_id) VALUES(?, ?, ?, ?)");

            $statement->execute([$name, $number, $bio, $user_id]);

            return $this->connection->lastInsertId();
        } finally {
            $statement->closeCursor();
        }   
    }

    public function update(Contact $contact): void
    {
        try {
            $statement = $this->connection->prepare("UPDATE contacts SET name = ?, number = ?, bio = ? WHERE id = ? AND user_id = ?");

            $statement->execute([$contact->getName(), $contact->getNumber(), $contact->getBio(), $contact->getId(), $contact->getUserId()]);
        } finally {
            $statement->closeCursor();
        }   
    }

    public function delete(int $id, int $user_id): void
    {
        try {
            $statement = $this->connection->prepare("DELETE FROM contacts WHERE id = ? AND user_id = ?");

            $statement->execute([$id, $user_id]);
        } finally {
            $statement->closeCursor();
        }   
    }
}