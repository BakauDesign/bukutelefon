<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Buku Telefon</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="bg-white p-8 rounded-xl shadow-lg max-w-md w-full relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-10 -mt-10 w-32 h-32 bg-blue-500 rounded-full opacity-10"></div>
        <div class="absolute bottom-0 left-0 -ml-10 -mb-10 w-24 h-24 bg-blue-500 rounded-full opacity-10"></div>

        <div class="text-center mb-8 relative z-10">
            <div class="bg-blue-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-white text-3xl shadow">
                <i class="fas fa-wallet"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">Sistem Buku Telefon</h2>
            <p class="text-sm text-gray-500 mt-1">Silakan daftarkan akun Anda</p>
        </div>

        <?php if (isset($errorMessage)): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm text-center font-medium">
                <i class="fas fa-exclamation-triangle mr-1"></i> <?= htmlspecialchars($errorMessage) ?>
            </div>
        <?php endif; ?>

        <form action="/05TPLP003_AchmadJulian/bukutelefon/user/buat-akun" method="POST" class="relative z-10">
            <div class="mb-4">
                <label for="username" class="block text-gray-700 font-medium mb-2">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <i class="fas fa-user"></i>
                    </span>
                    <input type="text" name="username" id="username" required placeholder="Masukkan Username" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>
            </div>

            <div class="mb-4">
                <label for="fullname" class="block text-gray-700 font-medium mb-2">Fullname</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <i class="fas fa-user"></i>
                    </span>
                    <input type="text" name="fullname" id="fullname" required placeholder="Masukkan Fullname" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>
            </div>

            <div class="mb-6">
                <label for="password" class="block text-gray-700 font-medium mb-2">Kata Sandi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" name="password" id="password" required placeholder="Masukkan Kata Sandi" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded hover:bg-blue-700 transition shadow-md">
                DAFTAR SEKARANG <i class="fas fa-sign-in-alt ml-2"></i>
            </button>
        </form>
    </div>

</body>
</html>