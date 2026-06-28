<?php

namespace App\Repository;

use App\Repository\UserRepository;
use App\Model\User;
use PDO;

class UserRepositoryImpl implements UserRepository
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function findByUsername(string $username): ?User
    {
        $statement = $this->connection->prepare("SELECT * FROM users WHERE username = ?");
        $statement->execute([$username]);

        try {
            if ($row = $statement->fetch()) {
                $user = new User();

                foreach($row as $key => $value) {
                    if (property_exists($user, $key)) {
                        $user->$key = $value;
                    }
                }
                return $user;
            } else {
                return null;
            }
        } finally {
            $statement->closeCursor();
        }

    }

    public function save(string $username, string $fullname, string $password): string
    {
        try {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            $statement = $this->connection->prepare("INSERT INTO users (username, fullname, password) VALUES (?, ?, ?)");
            $statement->execute([$username, $fullname, $hashedPassword]);
    
        } finally {
            $statement->closeCursor();
            return $username;
        }
    }
}