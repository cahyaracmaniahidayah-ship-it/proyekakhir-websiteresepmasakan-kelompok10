<?php
include '../config/koneksi.php';
require_login('../auth/login.php');

if (isset($_POST['simpan'])) {
    $judul = trim($_POST['judul'] ?? '');
    $kategori = (int)($_POST['kategori'] ?? 0);
    $bahan = trim($_POST['bahan'] ?? '');
    $langkah = trim($_POST['langkah'] ?? '');

    if ($judul === '' || $kategori <= 0 || $bahan === '' || $langkah === '') {
        set_flash('error', 'Semua field wajib diisi.');
    } else {
        $uploadError = '';
        $foto = upload_recipe_image('foto', '../assets/img', $uploadError, 'default.jpg');

        if ($foto === false) {
            set_flash('error', $uploadError);
        } else {
            $stmt = mysqli_prepare($conn, "
                INSERT INTO resep (id_user, id_kategori, judul_resep, foto, bahan, langkah)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $id_user = (int)$_SESSION['id_user'];
            mysqli_stmt_bind_param($stmt, 'iissss', $id_user, $kategori, $judul, $foto, $bahan, $langkah);

            if (mysqli_stmt_execute($stmt)) {
                $id_resep = mysqli_insert_id($conn);
                log_activity($conn, 'Menambahkan resep ' . $judul, $id_resep);
                set_flash('success', 'Resep berhasil ditambahkan.');
                header('Location: resep_saya.php');
                exit;
            }

            set_flash('error', 'Resep gagal ditambahkan.');
            mysqli_stmt_close($stmt);
        }
    }

    header('Location: tambah_resep.php');
    exit;
}

$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<title>Tambah Resep</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="bg-gray-100">

<div class="max-w-3xl mx-auto card-panel card-panel-pad bg-white p-6 mt-10 rounded-xl shadow">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Tambah Resep</h1>
        <a href="dashboard.php" class="text-orange-500">Kembali Dashboard</a>
    </div>

    <?php show_flash(); ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="judul" placeholder="Judul Resep" required class="w-full border p-3 rounded mb-4">

        <select name="kategori" required class="w-full border p-3 rounded mb-4">
            <option value="">Pilih Kategori</option>
            <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                <option value="<?= (int)$k['id_kategori']; ?>"><?= e($k['nama_kategori']); ?></option>
            <?php endwhile; ?>
        </select>

        <input type="file" name="foto" accept="image/jpeg,image/png,image/gif,image/webp" required class="w-full border p-3 rounded mb-2">
        <p class="text-sm text-gray-500 mb-4">Format: JPG, PNG, GIF, atau WEBP. Maksimal 2MB.</p>

        <textarea name="bahan" rows="5" placeholder="Bahan" required class="w-full border p-3 rounded mb-4"></textarea>
        <textarea name="langkah" rows="5" placeholder="Langkah" required class="w-full border p-3 rounded mb-4"></textarea>

        <button name="simpan" class="bg-orange-500 text-white px-6 py-3 rounded">Simpan</button>
    </form>
</div>

</body>
</html>
