<?php

namespace App\Model;

class Contact
{
    public ?int $id = null;
    public ?string $name = null;
    public ?string $avatarPath = null;
    public ?string $number = null;
    public ?string $bio = null;
    public ?int $userId = null;

    public function __construct(
        ?int $id = null,
        ?string $name = null,
        ?string $avatarPath = null,
        ?string $number = null,
        ?string $bio = null,
        ?int $userId = null
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->avatarPath = $avatarPath;
        $this->number = $number;
        $this->bio = $bio;
        $this->userId = $userId;
    }
    
    public function getId()
    {
        return $this->id;
    }
    
    public function getName()
    {
        return $this->name;
    }
    
    public function getAvatarPath()
    {
        return $this->avatarPath;
    }

    public function getNumber()
    {
        return $this->number;
    }

    public function getBio()
    {
        return $this->bio;
    }
    
    public function getUserId()
    {
        return $this->userId;
    }

    public function setId(int $id)
    {
        $this->id = $id;
    }
    
    public function setName(string $name)
    {
        $this->name = $name;
    }
    
    public function setAvatarPath(string $avatarPath)
    {
        $this->avatarPath = $avatarPath;
    }

    public function setNumber(string $number)
    {
        $this->number = $number;
    }

    public function setBio(string $bio)
    {
        $this->bio = $bio;
    }

    public function setUserId(int $userId)
    {
        $this->userId = $userId;
    }
}