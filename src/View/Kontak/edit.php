<?php 
    require_once VIEW_PATH . '/Components/FormComponents.php';
    require_once __DIR__ . '/../header.php';
?>

<div class="max-w-2xl bg-white p-8 rounded-lg shadow">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Kontak</h2>

    <?php if (isset($errorMessage)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            <?= htmlspecialchars($errorMessage) ?>
        </div>
        <?= $contact?>
    <?php endif; ?>

    <form action="/05TPLP003_AchmadJulian/bukutelefon/kontak/edit-kontak/<?= htmlspecialchars($contact->getId()) ?>" method="POST" enctype="multipart/form-data">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php
                renderInput('avatar', 'Foto Kontak', 'file', '', 'Masukkan foto kontak');
                renderInput('name', 'Nama Kontak', 'text', $contact->getName(), 'Masukkan nama');
                renderInput('bio', 'Bio Singkat', 'text', $contact->getBio(), 'Masukkan bio singkat');
                renderInput('number', 'Nomor Telepon', 'text', $contact->getNumber(), 'Masukkan nomor telepon');
            ?>
        </div>

        <div class="flex justify-end gap-2 mt-6">
            <a href="/05TPLP003_AchmadJulian/bukutelefon/kontak" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Batal</a>
            <?php renderButtonSubmit('Simpan Kontak'); ?>
        </div>
    </form>
</div>



<?php require_once __DIR__ . '/../footer.php'; ?>