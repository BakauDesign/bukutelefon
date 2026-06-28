<?php

define('VIEW_PATH', __DIR__ . '/src/View/');
define('BASE_URL', '/05TPLP003_AchmadJulian/bukutelefon');
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

use App\App\Router;
use App\Middleware\AuthMiddleware;

use App\Controller\UserController;
use App\Controller\ContactController;

Router::add("POST", '/user/masuk', UserController::class, 'login');
Router::add("POST", '/user/buat-akun', UserController::class, 'register');
Router::add("GET", '/user/masuk', UserController::class, 'loginView');
Router::add("GET", '/user/buat-akun', UserController::class, 'registerView');
Router::add("GET", '/user/keluar', UserController::class, 'logout');

Router::add("GET", '/kontak', ContactController::class, 'index', [AuthMiddleware::class]);
Router::add("GET", '/kontak/edit-kontak/([a-zA-Z0-9_]+)', ContactController::class, 'updateContactView', [AuthMiddleware::class]);
Router::add("GET", '/kontak/tambah-kontak', ContactController::class, 'createContactView', [AuthMiddleware::class]);
Router::add("POST", '/kontak/tambah-kontak', ContactController::class, 'createContact', [AuthMiddleware::class]);
Router::add("POST", '/kontak/edit-kontak/([a-zA-Z0-9_]+)', ContactController::class, 'updateContact', [AuthMiddleware::class]);
Router::add("GET", '/kontak/hapus-kontak/([a-zA-Z0-9_]+)', ContactController::class, 'deleteContact', [AuthMiddleware::class]);

Router::run();