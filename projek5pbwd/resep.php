<?php
include 'config/koneksi.php';

$id_user = (int)($_SESSION['id_user'] ?? 0);
$keyword = trim($_GET['keyword'] ?? '');
$sort = $_GET['sort'] ?? '';
$keywordSql = mysqli_real_escape_string($conn, $keyword);
$orderBy = ($sort === 'populer')
    ? 'total_favorit DESC, r.tanggal_upload DESC'
    : 'r.tanggal_upload DESC';

$query = mysqli_query($conn, "
SELECT
    r.*,
    u.nama,
    COALESCE(k.nama_kategori, 'Tanpa Kategori') AS nama_kategori,
    (SELECT COUNT(*) FROM favorit f WHERE f.id_resep = r.id_resep) AS total_favorit,
    (SELECT COUNT(*) FROM favorit f WHERE f.id_resep = r.id_resep AND f.id_user = $id_user) AS sudah_favorit
FROM resep r
JOIN users u ON r.id_user = u.id_user
LEFT JOIN kategori k ON r.id_kategori = k.id_kategori
WHERE
    r.judul_resep LIKE '%$keywordSql%'
    OR r.bahan LIKE '%$keywordSql%'
    OR u.nama LIKE '%$keywordSql%'
    OR k.nama_kategori LIKE '%$keywordSql%'
ORDER BY $orderBy
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<title>Pencarian Resep</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="bg-gray-100">

<div class="max-w-7xl mx-auto py-10 px-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Hasil Pencarian</h1>
        <a href="index.php" class="text-orange-500">Kembali Beranda</a>
    </div>

    <?php show_flash(); ?>

    <form method="GET" class="mb-8 flex gap-2">
        <input type="text" name="keyword" value="<?= e($keyword); ?>" placeholder="Cari resep..." class="border p-3 w-full rounded">
        <select name="sort" class="border p-3 rounded">
            <option value="" <?= $sort === '' ? 'selected' : ''; ?>>Terbaru</option>
            <option value="populer" <?= $sort === 'populer' ? 'selected' : ''; ?>>Populer</option>
        </select>
        <button class="bg-orange-500 text-white px-6 rounded">Cari</button>
    </form>

    <div class="grid md:grid-cols-3 gap-6">
        <?php if (mysqli_num_rows($query) === 0): ?>
            <div class="md:col-span-3 bg-white p-6 rounded-xl shadow text-center text-gray-500">Resep tidak ditemukan.</div>
        <?php endif; ?>

        <?php while ($row = mysqli_fetch_assoc($query)): ?>
            <div class="recipe-card bg-white rounded-xl shadow overflow-hidden">
                <img src="<?= e(recipe_image($row['foto'])); ?>" class="food-thumb h-52" loading="lazy" alt="<?= e($row['judul_resep']); ?>">
                <div class="p-4">
                    <h3 class="text-xl font-bold"><?= e($row['judul_resep']); ?></h3>
                    <p class="text-gray-500">Oleh <?= e($row['nama']); ?> - <?= e($row['nama_kategori']); ?></p>
                    <p class="text-sm text-gray-600 mt-2"><?= (int)$row['total_favorit']; ?> favorit</p>

                    <div class="flex items-center justify-between mt-3 gap-2">
                        <a href="detail_resep.php?id=<?= (int)$row['id_resep']; ?>" class="text-orange-500 inline-block">Lihat Detail</a>

                        <?php if (isset($_SESSION['id_user'])): ?>
                            <form method="POST" action="user/toggle_favorit.php">
                                <input type="hidden" name="id_resep" value="<?= (int)$row['id_resep']; ?>">
                                <input type="hidden" name="redirect" value="<?= e($_SERVER['REQUEST_URI']); ?>">
                                <button class="text-sm px-3 py-2 rounded-lg <?= ((int)$row['sudah_favorit'] > 0) ? 'bg-red-100 text-red-600' : 'bg-orange-100 text-orange-600'; ?>">
                                    <?= ((int)$row['sudah_favorit'] > 0) ? 'Hapus Favorit' : 'Favorit'; ?>
                                </button>
                            </form>
                        <?php else: ?>
                            <a href="auth/login.php" class="text-sm px-3 py-2 rounded-lg bg-orange-100 text-orange-600">Favorit</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
