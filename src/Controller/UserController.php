<?php

namespace App\Controller;

use App\Config\Database;
use App\Config\JwtHelper;
use App\Repository\UserRepositoryImpl;
use App\Service\UserService;
use App\Service\UserServiceImpl;
use Exception;

class UserController
{
    private UserService $userService;

    /**
     * Constructor
     * Melakukan inisialisasi Dependency Injection.
     * Controller membutuhkan Service, Service membutuhkan Repository, dan Repository membutuhkan Database.
     */
    public function __construct()
    {
        $connection = Database::getConnection();
        $repository = new UserRepositoryImpl($connection);
        $this->userService = new UserServiceImpl($repository);
    }

    public function loginView(): void
    {
        if (!isset($_COOKIE['phonebook_token'])) {
            require_once VIEW_PATH . 'Login/index.php';
            exit();
        }

        header("Location: /05TPLP003_AchmadJulian/bukutelefon/kontak");
        exit();
    }

    public function registerView(): void
    {
        if (!isset($_COOKIE['phonebook_token'])) {
            require_once VIEW_PATH . 'Register/index.php';
            exit();
        }

        header("Location: /05TPLP003_AchmadJulian/bukutelefon/kontak");
        exit();
    }

    public function login(): void
    {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        try {
            $user = $this->userService->verify($username, $password);

            if ($user) {
                setcookie('phonebook_token', JwtHelper::createToken($user), [
                    'expires' => time() + 604800,
                    'path' => '/',
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);
            }            

            // Pastikan path redirect ini juga diperbaiki!
            header("Location: /05TPLP003_AchmadJulian/bukutelefon/kontak");
            exit();
        } catch (Exception $e) {
            // MATIKAN SEMENTARA HEADER INI UNTUK DEBUGGING
            // header("Location: /05TPLP003_AchmadJulian/bukutelefon/user/masuk");
            
            // Biarkan script mati dan mencetak pesan error aslinya ke layar
            die("Error terdeteksi saat login: " . $e->getMessage());
        }
    }

    public function register(): void
    {
        $username = $_POST['username'] ?? '';
        $fullname = $_POST['fullname'] ?? '';
        $password = $_POST['password'] ?? '';

        try {
            $user = $this->userService->create($username, $fullname, $password);

            setcookie('phonebook_token', JwtHelper::createToken($user), [
                'expires' => time() + 604800,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            header("Location: /05TPLP003_AchmadJulian/bukutelefon/kontak");
            exit();
        } catch (Exception $e) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $_SESSION['error'] = $e->getMessage();

            header("Location: /05TPLP003_AchmadJulian/bukutelefon/kontak/user/buat-akun");
            die("Error terdeteksi: " . $e->getMessage());
        }
    }

    public function logout(): void
    {
        $this->userService->logout();
        header("Location: /05TPLP003_AchmadJulian/bukutelefon/user/masuk");
        exit();
    }
}