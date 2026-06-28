<?php
    use App\Config\JwtHelper;

    $token = $_COOKIE['phonebook_token'];
    $currentUser = JwtHelper::getUserUsernameFromToken($token);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Buku Telefon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">

    <aside id="sidebar" class="bg-blue-800 text-white w-64 flex-shrink-0 transition-all duration-300">
        <div class="p-4 border-b border-blue-700">
            <h2 class="text-2xl font-bold text-center">Buku Telefon</h2>
        </div>
        <nav class="mt-4">
            <div class="px-4 py-2 mt-2 text-xs font-semibold text-blue-300 uppercase tracking-wider">Menu Utama</div>
            <a href="/05TPLP003_AchmadJulian/bukutelefon/dashboard" class="block py-3 px-4 hover:bg-blue-700 transition"><i class="fas fa-home w-6"></i> Dashboard</a>
            

            <a href="/05TPLP003_AchmadJulian/bukutelefon/kontak" class="block py-3 px-4 hover:bg-blue-700 transition"><i class="fas fa-address-book w-6"></i> Daftar Kontak</a>

        </nav>
    </aside>
    <div class="flex-1 flex flex-col h-screen overflow-y-auto">
        <header class="bg-white shadow p-4 flex justify-between items-center relative z-20">
            <button id="sidebarToggle" class="text-gray-600 focus:outline-none hover:text-blue-800 transition">
                <i class="fas fa-bars text-xl"></i>
            </button>
            
            <div class="relative">
                <button id="userMenuBtn" class="flex items-center text-gray-700 focus:outline-none hover:text-blue-600 transition">
                    <div class="text-right mr-3 hidden md:block">
                        <p class="font-bold text-sm leading-tight"><?= htmlspecialchars($currentUser ?? 'Pengguna') ?></p>
                        <p class="text-xs text-gray-500 capitalize leading-tight">Pengguna</p>
                    </div>
                    <i class="fas fa-user-circle text-3xl text-blue-600"></i>
                    <i class="fas fa-chevron-down text-xs ml-2 text-gray-500"></i>
                </button>

                <div id="userDropdown" class="hidden absolute right-0 mt-3 w-48 bg-white rounded-lg shadow-xl border border-gray-100 py-2">
                    <div class="px-4 py-2 border-b md:hidden">
                        <p class="font-bold text-sm"><?= htmlspecialchars($currentUser['nama_petugas'] ?? 'Pengguna') ?></p>
                        <p class="text-xs text-gray-500 capitalize"><?= htmlspecialchars($currentUser['level'] ?? 'Guest') ?></p>
                    </div>
                    <a href="/05TPLP003_AchmadJulian/bukutelefon/user/keluar" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-800 transition">
                        <i class="fas fa-sign-out-alt mr-2"></i> Keluar (Logout)
                    </a>
                </div>
            </div>
        </header>

        <main class="p-6">