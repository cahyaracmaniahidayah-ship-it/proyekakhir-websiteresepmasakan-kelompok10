<?php
include '../config/koneksi.php';
require_login('../auth/login.php');

$id = (int)($_GET['id'] ?? 0);
$id_user = (int)$_SESSION['id_user'];

$query = mysqli_query($conn, "SELECT * FROM resep WHERE id_resep=$id AND id_user=$id_user LIMIT 1");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('error', 'Resep tidak ditemukan atau bukan milik kamu.');
    header('Location: resep_saya.php');
    exit;
}

if (isset($_POST['update'])) {
    $judul = trim($_POST['judul'] ?? '');
    $kategoriId = (int)($_POST['kategori'] ?? 0);
    $bahan = trim($_POST['bahan'] ?? '');
    $langkah = trim($_POST['langkah'] ?? '');

    if ($judul === '' || $kategoriId <= 0 || $bahan === '' || $langkah === '') {
        set_flash('error', 'Semua field wajib diisi.');
        header('Location: edit_resep.php?id=' . $id);
        exit;
    }

    $uploadError = '';
    $foto = upload_recipe_image('foto', '../assets/img', $uploadError, $data['foto']);

    if ($foto === false) {
        set_flash('error', $uploadError);
        header('Location: edit_resep.php?id=' . $id);
        exit;
    }

    $stmt = mysqli_prepare($conn, "
        UPDATE resep
        SET judul_resep=?, id_kategori=?, foto=?, bahan=?, langkah=?
        WHERE id_resep=? AND id_user=?
    ");
    mysqli_stmt_bind_param($stmt, 'sisssii', $judul, $kategoriId, $foto, $bahan, $langkah, $id, $id_user);

    if (mysqli_stmt_execute($stmt)) {
        if ($foto !== $data['foto']) {
            delete_recipe_image('../assets/img', $data['foto']);
        }
        log_activity($conn, 'Memperbarui resep ' . $judul, $id);
        set_flash('success', 'Resep berhasil diperbarui.');
        header('Location: resep_saya.php');
        exit;
    }

    set_flash('error', 'Resep gagal diperbarui.');
    header('Location: edit_resep.php?id=' . $id);
    exit;
}

$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<title>Edit Resep</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="bg-gray-100">

<div class="max-w-3xl mx-auto mt-10 card-panel card-panel-pad bg-white p-6 rounded-xl shadow">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Edit Resep</h1>
        <a href="resep_saya.php" class="text-orange-500">Kembali Resep Saya</a>
    </div>

    <?php show_flash(); ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="judul" value="<?= e($data['judul_resep']); ?>" required class="w-full border p-3 rounded mb-4">

        <select name="kategori" required class="w-full border p-3 rounded mb-4">
            <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                <option value="<?= (int)$k['id_kategori']; ?>" <?= ((int)$k['id_kategori'] === (int)$data['id_kategori']) ? 'selected' : ''; ?>>
                    <?= e($k['nama_kategori']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <div class="mb-4">
            <img src="<?= e(recipe_image($data['foto'], '../')); ?>" class="food-thumb-preview mb-2" loading="lazy" alt="<?= e($data['judul_resep']); ?>">
            <input type="file" name="foto" accept="image/jpeg,image/png,image/gif,image/webp" class="w-full border p-3 rounded">
            <p class="text-sm text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti gambar. Maksimal 2MB.</p>
        </div>

        <textarea name="bahan" rows="5" required class="w-full border p-3 rounded mb-4"><?= e($data['bahan']); ?></textarea>
        <textarea name="langkah" rows="5" required class="w-full border p-3 rounded mb-4"><?= e($data['langkah']); ?></textarea>

        <button name="update" class="bg-orange-500 text-white px-6 py-3 rounded">Update</button>
    </form>
</div>

</body>
</html>
