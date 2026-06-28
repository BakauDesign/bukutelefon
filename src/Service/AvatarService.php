<?php

namespace App\Service;

interface AvatarService
{
    public function uploadAvatar(int $id, int $user_id, array $file): void;
    public function deleteAvatar(int $id, int $user_id): void;
}