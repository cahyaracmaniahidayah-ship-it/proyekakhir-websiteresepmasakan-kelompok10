<?php
include '../config/koneksi.php';
require_login('../auth/login.php');

$id_user = (int)$_SESSION['id_user'];
$query = mysqli_query($conn, "
SELECT r.*, COALESCE(k.nama_kategori, 'Tanpa Kategori') AS nama_kategori,
       (SELECT COUNT(*) FROM favorit f WHERE f.id_resep = r.id_resep) AS total_favorit
FROM resep r
LEFT JOIN kategori k ON r.id_kategori = k.id_kategori
WHERE r.id_user=$id_user
ORDER BY r.tanggal_upload DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<title>Resep Saya</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="bg-gray-100">

<div class="max-w-6xl mx-auto py-10 px-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Resep Saya</h1>
        <div class="flex gap-3">
            <a href="dashboard.php" class="bg-white px-4 py-2 rounded shadow">Dashboard</a>
            <a href="tambah_resep.php" class="bg-orange-500 text-white px-4 py-2 rounded">Tambah Resep</a>
        </div>
    </div>

    <?php show_flash(); ?>

    <table class="w-full mt-6 bg-white rounded-xl shadow overflow-hidden">
        <tr class="bg-gray-200">
            <th class="p-3">Foto</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Favorit</th>
            <th>Aksi</th>
        </tr>

        <?php if (mysqli_num_rows($query) === 0): ?>
            <tr><td colspan="5" class="p-6 text-center text-gray-500">Belum ada resep.</td></tr>
        <?php endif; ?>

        <?php while ($row = mysqli_fetch_assoc($query)): ?>
            <tr class="border-b text-center">
                <td class="p-3"><img src="<?= e(recipe_image($row['foto'], '../')); ?>" class="food-thumb-table" loading="lazy" alt="<?= e($row['judul_resep']); ?>"></td>
                <td><?= e($row['judul_resep']); ?></td>
                <td><?= e($row['nama_kategori']); ?></td>
                <td><?= (int)$row['total_favorit']; ?> favorit</td>
                <td>
                    <a href="../detail_resep.php?id=<?= (int)$row['id_resep']; ?>" class="text-orange-500">Detail</a>
                    <span class="mx-1">|</span>
                    <a href="edit_resep.php?id=<?= (int)$row['id_resep']; ?>" class="text-blue-500">Edit</a>
                    <span class="mx-1">|</span>
                    <a href="hapus_resep.php?id=<?= (int)$row['id_resep']; ?>" onclick="return confirm('Hapus resep ini?')" class="text-red-500">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
