<?php
include '../config/koneksi.php';
require_admin('../auth/login.php', '../index.php');

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $foto = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto FROM resep WHERE id_resep=$id LIMIT 1"));

    if (mysqli_query($conn, "DELETE FROM resep WHERE id_resep=$id")) {
        if ($foto) {
            delete_recipe_image('../assets/img', $foto['foto']);
        }
        log_activity($conn, 'Admin menghapus resep', $id);
        set_flash('success', 'Resep berhasil dihapus.');
    } else {
        set_flash('error', 'Resep gagal dihapus.');
    }

    header('Location: resep.php');
    exit;
}

$keyword = trim($_GET['keyword'] ?? '');
$keywordSql = mysqli_real_escape_string($conn, $keyword);

$query = mysqli_query($conn, "
SELECT r.*, u.nama, COALESCE(k.nama_kategori, 'Tanpa Kategori') AS nama_kategori,
       (SELECT COUNT(*) FROM favorit f WHERE f.id_resep = r.id_resep) AS total_favorit
FROM resep r
JOIN users u ON r.id_user = u.id_user
LEFT JOIN kategori k ON r.id_kategori = k.id_kategori
WHERE r.judul_resep LIKE '%$keywordSql%' OR u.nama LIKE '%$keywordSql%' OR k.nama_kategori LIKE '%$keywordSql%'
ORDER BY r.tanggal_upload DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<title>Kelola Resep</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="../assets/css/app.css">
</head>

<body class="bg-gray-100">

<div class="max-w-7xl mx-auto py-10 px-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Kelola Resep</h1>
        <a href="dashboard.php" class="text-orange-500">Kembali Dashboard</a>
    </div>

    <?php show_flash(); ?>

    <form method="GET" class="mb-8 flex">
        <input type="text" name="keyword" value="<?= e($keyword); ?>" placeholder="Cari resep..." class="border p-3 w-full rounded-l">
        <button class="bg-orange-500 text-white px-6 rounded-r">Cari</button>
    </form>

    <div class="recipe-card bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full">
            <tr class="bg-orange-500 text-white">
                <th class="p-3">Foto</th>
                <th>Judul</th>
                <th>Pembuat</th>
                <th>Kategori</th>
                <th>Favorit</th>
                <th>Aksi</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($query)): ?>
                <tr class="border-b text-center">
                    <td class="p-3"><img src="<?= e(recipe_image($row['foto'], '../')); ?>" class="food-thumb-table" loading="lazy" alt="<?= e($row['judul_resep']); ?>"></td>
                    <td><?= e($row['judul_resep']); ?></td>
                    <td><?= e($row['nama']); ?></td>
                    <td><?= e($row['nama_kategori']); ?></td>
                    <td><?= (int)$row['total_favorit']; ?></td>
                    <td>
                        <a href="../detail_resep.php?id=<?= (int)$row['id_resep']; ?>" class="text-blue-500">Detail</a>
                        <span class="mx-1">|</span>
                        <a href="?hapus=<?= (int)$row['id_resep']; ?>" onclick="return confirm('Hapus resep ini?')" class="text-red-500">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

</body>
</html>
