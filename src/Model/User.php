<?php

namespace App\Model;

class User
{
    public ?int $id = null;

    public ?string $username = null;
    public ?string $fullname = null;
    public ?string $password = null;

    public function __construct(
        ?int $id = null, 
        ?string $username = null, 
        ?string $fullname = null, 
        ?string $password = null
    ) {
        $this->id = $id;
        $this->username = $username;
        $this->fullname = $fullname;
        $this->password = $password;
    }
}