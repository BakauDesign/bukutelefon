<?php

namespace App\Controller;

use App\Config\Database;
use App\Config\JwtHelper;

use App\Repository\ContactRepositoryImpl;
use App\Service\ContactService;
use App\Model\Contact;
use App\Service\ContactServiceImpl;

use App\Repository\AvatarRepositoryImpl;
use App\Service\AvatarService;
use App\Service\AvatarServiceImpl;

use Exception;

/**
 * Class ContactController
 * Mengatur alur lalu lintas data antara View (Antarmuka) dan Service (Logika Bisnis) untuk entitas Contact.
 */
class ContactController
{
    private ContactService $contactService;
    private AvatarService $avatarService;

     /**
     * Constructor
     * Melakukan inisialisasi Dependency Injection.
     * Controller membutuhkan Service, Service membutuhkan Repository, dan Repository membutuhkan Database.
     */
    public function __construct()
    {
        $connection = Database::getConnection();
        $contactRepository = new ContactRepositoryImpl($connection);
        $avatarRepository = new AvatarRepositoryImpl($connection);

        $this->contactService = new ContactServiceImpl($contactRepository);
        $this->avatarService = new AvatarServiceImpl($avatarRepository);
    }

    public function createView(): void
    {
        if (!isset($_COOKIE['phonebook_token'])) {
            require_once VIEW_PATH . 'User/Register/index.php';
            exit();
        }

        header("Location: /beranda");
    }

    /**
     * Menampilkan halaman utama data kontak (Read All).
     */
    public function index(): void
    {
        $cookie = $_COOKIE['phonebook_token'];

        try {
            $contacts = $this->contactService->getAll(JwtHelper::getUserIdFromToken($cookie));

            require_once VIEW_PATH . 'Kontak/index.php';
            exit();
        } catch (Exception $e) {
            exit();
        }
    }

    public function createContactView(): void
    {
        try {
            // $contacts = $this->contactService->getById($id);

            require_once VIEW_PATH . 'Kontak/tambah.php';
            exit();
        } catch (Exception $e) {
            exit();
        }
    }

    public function updateContactView($id): void
    {
        $cookie = $_COOKIE['phonebook_token'];

        try {
            $contact = $this->contactService->getById($id, JwtHelper::getUserIdFromToken($cookie));

            require_once VIEW_PATH . 'Kontak/edit.php';
            exit();
        } catch (Exception $e) {
            die("Error saat memuat halaman edit: " . $e->getMessage());
        }
    }

    public function createContact(): void
    {
        $cookie = $_COOKIE['phonebook_token'];

        $user_id = JwtHelper::getUserIdFromToken($cookie);
        $name = $_POST['name'] ?? '';
        $number = $_POST['number'] ?? '';
        $bio = $_POST['bio'] ?? '';

        if (!isset($_FILES['avatar'])) {
            exit();
        }

        try {
            $id = $this->contactService->create($name, $number, $bio, $user_id);
            $this->avatarService->uploadAvatar($id, $user_id, $_FILES['avatar']);

            header("Location: " . BASE_URL . "/kontak");

            exit();
        } catch (Exception $e) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $_SESSION['error'] = $e->getMessage();

            exit();
        }
    }

    public function updateContact(int $id): void
    {
        $cookie = $_COOKIE['phonebook_token'];
        $userId = JwtHelper::getUserIdFromToken($cookie);

        $contact = new Contact(
            $id,
            $_POST['name'] ?? '',
            $_POST['number'] ?? '',
            $_POST['bio'] ?? '',
            $userId
        );

        if (!isset($_FILES['avatar'])) {
            exit();
        }

        try {
            $this->contactService->update($contact);
            $this->avatarService->deleteAvatar($id, $userId);
            $this->avatarService->uploadAvatar($id, $userId, $_FILES['avatar']);

            header("Location: " . BASE_URL . "/kontak");

            exit();
        } catch (Exception $e) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $_SESSION['error'] = $e->getMessage();

            header("Location: /05TPLP003_AchmadJulian/bukutelefon/kontak/edit-kontak/$id");
            exit();
        }
    }

    // public function updateAvatar(): void
    // {
    //     if (!isset($_FILES['avatar'])) {
    //         exit();
    //     }

    //     $cookie = $_COOKIE['phonebook_token'];

    //     $user_id = JwtHelper::getUserIdFromToken($cookie);

    //     try {
    //         $this->contactService->updateAvatar($user_id, $_FILES['avatar']);
    //     } finally {
    //         exit();
    //     }
    // }

    public function deleteContact(int $id): void
    {
        $cookie = $_COOKIE['phonebook_token'];
        $userId = JwtHelper::getUserIdFromToken($cookie);

        try {
            $this->contactService->delete($id, $userId);

            header("Location: " . BASE_URL . "/kontak");

            exit();
        } catch (Exception $e) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $_SESSION['error'] = $e->getMessage();

            header("Location: /05TPLP003_AchmadJulian/bukutelefon/kontak");
            exit();
        }
    }
}