<?php
include '../config/koneksi.php';
require_login('../auth/login.php');

$id_user = (int)$_SESSION['id_user'];
$query = mysqli_query($conn, "
SELECT f.*, r.judul_resep, r.foto, u.nama, COALESCE(k.nama_kategori, 'Tanpa Kategori') AS nama_kategori
FROM favorit f
JOIN resep r ON f.id_resep = r.id_resep
JOIN users u ON r.id_user = u.id_user
LEFT JOIN kategori k ON r.id_kategori = k.id_kategori
WHERE f.id_user=$id_user
ORDER BY f.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<title>Resep Favorit</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="bg-gray-100">

<div class="max-w-6xl mx-auto py-10 px-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Resep Favorit</h1>
        <a href="dashboard.php" class="text-orange-500">Kembali Dashboard</a>
    </div>

    <?php show_flash(); ?>

    <div class="grid md:grid-cols-3 gap-6">
        <?php if (mysqli_num_rows($query) === 0): ?>
            <div class="md:col-span-3 bg-white p-6 rounded-xl shadow text-center text-gray-500">Belum ada resep favorit.</div>
        <?php endif; ?>

        <?php while ($row = mysqli_fetch_assoc($query)): ?>
            <div class="recipe-card bg-white rounded-xl shadow overflow-hidden">
                <img src="<?= e(recipe_image($row['foto'], '../')); ?>" class="food-thumb h-52" loading="lazy" alt="<?= e($row['judul_resep']); ?>">
                <div class="p-4">
                    <h3 class="font-bold text-xl"><?= e($row['judul_resep']); ?></h3>
                    <p class="text-sm text-gray-500">Oleh <?= e($row['nama']); ?> - <?= e($row['nama_kategori']); ?></p>
                    <div class="flex justify-between items-center mt-3">
                        <a href="../detail_resep.php?id=<?= (int)$row['id_resep']; ?>" class="text-orange-500">Lihat Resep</a>
                        <form method="POST" action="toggle_favorit.php">
                            <input type="hidden" name="id_resep" value="<?= (int)$row['id_resep']; ?>">
                            <input type="hidden" name="redirect" value="<?= e($_SERVER['REQUEST_URI']); ?>">
                            <button class="bg-red-100 text-red-600 px-3 py-2 rounded-lg text-sm">Hapus Favorit</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
