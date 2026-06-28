<?php

namespace App\Repository;

use PDO;
use Exception;

class AvatarRepositoryImpl implements AvatarRepository
{
    private PDO $connection;

    private $uploadPath;

    public function __construct(PDO $connection) {
        $this->connection = $connection;
        $this->uploadPath = __DIR__ . '/../../public/uploads';
        
        // Create directory if it doesn't exist
        if (!is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }
    }

    public function save(int $id, int $user_id, string $tempFilePath, string $filename): void
    {
        try {
            $destination = "$this->uploadPath/$filename";

            // Move the file from XAMPP's temp directory to your project folder
            if (!move_uploaded_file($tempFilePath, $destination)) {
                throw new Exception("Failed to move uploaded file.");
            }

            // Save the relative path to the database
            $relativePath = "/uploads/$filename";

            $statement = $this->connection->prepare("UPDATE contacts SET avatar_path = ? WHERE id = ? AND user_id = ?");
            $statement->execute([$relativePath, $id, $user_id]);
    
        } finally {
            $statement->closeCursor();
        }
    }

    public function delete(int $id, int $user_id): void
    {
        try {
            $statement = $this->connection->prepare("SELECT avatar_path FROM contacts WHERE id = ? AND user_id = ?");
            $statement->execute([$id, $user_id]);
            $row = $statement->fetch(PDO::FETCH_ASSOC);

            $avatarPath = $row['avatar_path'];

            if (file_exists($avatarPath)) {
                unlink($avatarPath);
            }    
        } finally {
            $statement->closeCursor();
        }
    }
}