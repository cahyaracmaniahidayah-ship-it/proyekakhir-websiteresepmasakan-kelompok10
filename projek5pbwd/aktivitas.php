<?php
include 'config/koneksi.php';
require_login('auth/login.php');

$id_user = (int)$_SESSION['id_user'];
$isAdmin = (($_SESSION['role'] ?? '') === 'admin');

if ($isAdmin) {
    $query = mysqli_query($conn, "
        SELECT a.*, u.nama, r.judul_resep
        FROM aktivitas a
        JOIN users u ON a.id_user = u.id_user
        LEFT JOIN resep r ON a.id_resep = r.id_resep
        ORDER BY a.created_at DESC
        LIMIT 50
    ");
} else {
    $query = mysqli_query($conn, "
        SELECT a.*, u.nama, r.judul_resep
        FROM aktivitas a
        JOIN users u ON a.id_user = u.id_user
        LEFT JOIN resep r ON a.id_resep = r.id_resep
        WHERE a.id_user=$id_user
        ORDER BY a.created_at DESC
        LIMIT 50
    ");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<title>Aktivitas Pengguna</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="bg-gray-100">

<div class="max-w-5xl mx-auto py-10 px-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Aktivitas Pengguna</h1>
        <a href="index.php" class="text-orange-500">Kembali Beranda</a>
    </div>

    <?php show_flash(); ?>

    <div class="recipe-card bg-white rounded-xl shadow overflow-hidden">
        <?php if (mysqli_num_rows($query) === 0): ?>
            <p class="p-6 text-center text-gray-500">Belum ada aktivitas.</p>
        <?php endif; ?>

        <?php while ($row = mysqli_fetch_assoc($query)): ?>
            <div class="p-4 border-b flex items-start justify-between gap-4">
                <div>
                    <p>
                        <b><?= e($row['nama']); ?></b>
                        <?= e($row['aktivitas']); ?>
                        <?php if (!empty($row['judul_resep'])): ?>
                            <span class="text-gray-500">(<?= e($row['judul_resep']); ?>)</span>
                        <?php endif; ?>
                    </p>
                    <p class="text-sm text-gray-500"><?= e($row['created_at']); ?></p>
                </div>
                <?php if (!empty($row['id_resep'])): ?>
                    <a href="detail_resep.php?id=<?= (int)$row['id_resep']; ?>" class="text-orange-500 text-sm">Lihat</a>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
