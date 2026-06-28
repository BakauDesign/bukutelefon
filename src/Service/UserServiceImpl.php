<?php

namespace App\Service;

use App\Repository\UserRepository;
use App\Model\User;

class UserServiceImpl implements UserService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function verify(string $username, string $password): ?user
    {
        $user = $this->userRepository->findByUsername($username);

        if($user == null || !password_verify($password, $user->password)) {
            return null;
        } else {
            return $user;
        }
    }

    public function create(string $username, string $fullname, string $password): ?User
    {
        $user = $this->userRepository->findByUsername($username);

        if ($user !== null) {
            return $user;
        }

        $this->userRepository->save($username, $fullname, $password);

        $user = $this->userRepository->findByUsername($username);

        return $user;
    }

    public function logout(): void
    {
        setcookie('phonebook_token', "", time() - 3600, '/');
    }
}