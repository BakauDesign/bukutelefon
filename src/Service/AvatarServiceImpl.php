<?php

namespace App\Service;

use App\Repository\AvatarRepositoryImpl;
use Exception;

class AvatarServiceImpl implements AvatarService
{
    private $avatarRepository;

    public function __construct(AvatarRepositoryImpl $avatarRepository) {
        $this->avatarRepository = $avatarRepository;
    }

    public function uploadAvatar(int $id, int $user_id, array $file): void
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("File upload error code: " . $file['error']);
        }

        // 2. Validate File Size (e.g., limit to 2MB)
        if ($file['size'] > 2097152) {
            throw new Exception("File size exceeds the 2MB limit.");
        }

        // 3. Validate File Extension/MIME type
        $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);

        if (!in_array($mimeType, $allowedTypes)) {
            throw new Exception("Invalid file type.");
        }

        // 4. Generate unique filename to avoid overwrites
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newFilename = uniqid('doc_', true) . "." . $extension;

        // 5. Delegate to Repository
        $this->avatarRepository->save($id, $user_id, $file['tmp_name'], $newFilename);
    }

    public function deleteAvatar(int $id, int $user_id): void
    {
        $this->avatarRepository->delete($id, $user_id);
    }
}