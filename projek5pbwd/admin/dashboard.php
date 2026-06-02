<?php
include '../config/koneksi.php';
require_admin('../auth/login.php', '../index.php');

$totalUser = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$totalResep = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM resep"))['total'];
$totalKategori = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM kategori"))['total'];
$totalFavorit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM favorit"))['total'];
$totalAktivitas = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM aktivitas"))['total'];
$totalKomentar = 0;
if (table_exists($conn, 'komentar')) {
    $komentarCountQuery = @mysqli_query($conn, "SELECT COUNT(*) AS total FROM komentar");
    if ($komentarCountQuery) {
        $totalKomentar = mysqli_fetch_assoc($komentarCountQuery)['total'];
    }
}
$resepHariIni = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM resep WHERE DATE(tanggal_upload)=CURDATE()"))['total'];

$populer = mysqli_query($conn, "
SELECT r.id_resep, r.judul_resep, r.foto, u.nama,
       (SELECT COUNT(*) FROM favorit f WHERE f.id_resep = r.id_resep) AS total_favorit
FROM resep r
JOIN users u ON r.id_user = u.id_user
ORDER BY total_favorit DESC, r.tanggal_upload DESC
LIMIT 5
");

$aktivitas = mysqli_query($conn, "
SELECT a.*, u.nama, r.judul_resep
FROM aktivitas a
JOIN users u ON a.id_user = u.id_user
LEFT JOIN resep r ON a.id_resep = r.id_resep
ORDER BY a.created_at DESC
LIMIT 8
");

$kategori = mysqli_query($conn, "
SELECT k.nama_kategori, COUNT(r.id_resep) AS total
FROM kategori k
LEFT JOIN resep r ON r.id_kategori = k.id_kategori
GROUP BY k.id_kategori, k.nama_kategori
ORDER BY total DESC, k.nama_kategori ASC
LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="../assets/css/app.css">
</head>

<body class="bg-gray-100">
<div class="app-shell">
    <aside class="app-sidebar">
        <div class="brand-card mb-5">
            <div class="brand-line">
                <span class="logo-mark">RK</span>
                <div>
                    <div class="logo-title">ResepKita</div>
                    <div class="logo-subtitle">Panel Admin</div>
                </div>
            </div>
        </div>
        <nav>
            <a href="dashboard.php" class="nav-item active">Dashboard</a>
            <a href="user.php" class="nav-item">Kelola User</a>
            <a href="kategori.php" class="nav-item">Kelola Kategori</a>
            <a href="resep.php" class="nav-item">Kelola Resep</a>
            <a href="../aktivitas.php" class="nav-item">Aktivitas</a>
            <a href="../index.php" class="nav-item">Beranda</a>
            <a href="../logout.php" class="nav-item nav-danger">Logout</a>
        </nav>
    </aside>

    <main class="app-main">
        <header class="topbar">
            <div>
                <p class="eyebrow">Dashboard Admin</p>
                <h1 class="text-3xl md:text-4xl font-black tracking-tight">Kontrol semua data resep</h1>
            </div>
            <div class="flex items-center gap-3">
                <span class="pill badge-dark"><?= e($_SESSION['nama']); ?></span>
                <a href="resep.php" class="bg-orange-500 text-white px-5 py-3 rounded-xl">Kelola Resep</a>
            </div>
        </header>

        <div class="page-container">
            <?php show_flash(); ?>

            <section class="hero-panel mb-8">
                <div class="relative z-10 grid lg:grid-cols-3 gap-6 items-center">
                    <div class="lg:col-span-2">
                        <p class="eyebrow">Ringkasan Hari Ini</p>
                        <h2 class="hero-title mt-2">Pantau <span class="accent">resep, user,</span> dan aktivitas.</h2>
                        <p class="mt-4 text-gray-600 max-w-2xl">Dashboard ini sudah dibuat lebih visual agar statistik cepat terbaca, aktivitas mudah dipantau, dan aksi admin lebih cepat diakses.</p>
                    </div>
                    <div class="card-panel card-panel-pad">
                        <p class="stat-label">Resep baru hari ini</p>
                        <div class="flex items-end justify-between mt-3">
                            <span class="stat-number"><?= (int)$resepHariIni; ?></span>
                            <span class="stat-icon">HI</span>
                        </div>
                        <a href="resep.php" class="inline-flex mt-5 text-orange-500 font-bold">Lihat data resep</a>
                    </div>
                </div>
            </section>

            <section class="grid md:grid-cols-2 xl:grid-cols-6 gap-5 mb-8">
                <div class="stat-card"><div class="flex justify-between items-start"><div><p class="stat-label">Total User</p><h3 class="stat-number mt-3"><?= (int)$totalUser; ?></h3></div><span class="stat-icon">US</span></div></div>
                <div class="stat-card"><div class="flex justify-between items-start"><div><p class="stat-label">Total Resep</p><h3 class="stat-number mt-3"><?= (int)$totalResep; ?></h3></div><span class="stat-icon">RS</span></div></div>
                <div class="stat-card"><div class="flex justify-between items-start"><div><p class="stat-label">Kategori</p><h3 class="stat-number mt-3"><?= (int)$totalKategori; ?></h3></div><span class="stat-icon">KT</span></div></div>
                <div class="stat-card"><div class="flex justify-between items-start"><div><p class="stat-label">Total Favorit</p><h3 class="stat-number mt-3"><?= (int)$totalFavorit; ?></h3></div><span class="stat-icon">FV</span></div></div>
                <div class="stat-card"><div class="flex justify-between items-start"><div><p class="stat-label">Aktivitas</p><h3 class="stat-number mt-3"><?= (int)$totalAktivitas; ?></h3></div><span class="stat-icon">AK</span></div></div>
                <div class="stat-card"><div class="flex justify-between items-start"><div><p class="stat-label">Komentar</p><h3 class="stat-number mt-3"><?= (int)$totalKomentar; ?></h3></div><span class="stat-icon">KM</span></div></div>
            </section>

            <section class="grid xl:grid-cols-3 gap-6">
                <div class="xl:col-span-2 card-panel card-panel-pad">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <p class="eyebrow">Insight</p>
                            <h2 class="text-2xl font-black">Resep Populer</h2>
                        </div>
                        <a href="resep.php?keyword=" class="text-orange-500 font-bold">Kelola</a>
                    </div>

                    <div class="space-y-4">
                        <?php if (mysqli_num_rows($populer) === 0): ?>
                            <div class="empty-state">Belum ada resep populer.</div>
                        <?php endif; ?>
                        <?php while ($row = mysqli_fetch_assoc($populer)): ?>
                            <?php $percent = min(100, max(8, ((int)$row['total_favorit']) * 25)); ?>
                            <div class="flex flex-col md:flex-row md:items-center gap-4 p-3 rounded-2xl hover:bg-orange-50">
                                <img src="<?= e(recipe_image($row['foto'], '../')); ?>" class="food-thumb-sm" loading="lazy" alt="<?= e($row['judul_resep']); ?>">
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                                        <div>
                                            <h3 class="font-black text-lg truncate"><?= e($row['judul_resep']); ?></h3>
                                            <p class="text-sm text-gray-500">Oleh <?= e($row['nama']); ?></p>
                                        </div>
                                        <span class="badge"><?= (int)$row['total_favorit']; ?> favorit</span>
                                    </div>
                                    <div class="progress-track mt-3"><div class="progress-bar" style="width: <?= $percent; ?>%"></div></div>
                                </div>
                                <a href="../detail_resep.php?id=<?= (int)$row['id_resep']; ?>" class="text-orange-500 font-bold whitespace-nowrap">Detail</a>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <div class="card-panel card-panel-pad">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <p class="eyebrow">Realtime</p>
                            <h2 class="text-2xl font-black">Aktivitas</h2>
                        </div>
                        <a href="../aktivitas.php" class="text-orange-500 font-bold">Semua</a>
                    </div>
                    <div>
                        <?php if (mysqli_num_rows($aktivitas) === 0): ?>
                            <div class="empty-state">Belum ada aktivitas.</div>
                        <?php endif; ?>
                        <?php while ($row = mysqli_fetch_assoc($aktivitas)): ?>
                            <div class="activity-item">
                                <p class="font-semibold"><b><?= e($row['nama']); ?></b> <?= e($row['aktivitas']); ?></p>
                                <?php if (!empty($row['judul_resep'])): ?>
                                    <p class="text-sm text-gray-500"><?= e($row['judul_resep']); ?></p>
                                <?php endif; ?>
                                <p class="text-xs text-gray-500 mt-1"><?= e($row['created_at']); ?></p>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </section>

            <section class="grid lg:grid-cols-3 gap-6 mt-6">
                <div class="card-panel card-panel-pad lg:col-span-2">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="eyebrow">Kategori</p>
                            <h2 class="text-2xl font-black">Distribusi Resep</h2>
                        </div>
                        <a href="kategori.php" class="text-orange-500 font-bold">Atur kategori</a>
                    </div>
                    <div class="space-y-4">
                        <?php if (mysqli_num_rows($kategori) === 0): ?>
                            <div class="empty-state">Belum ada kategori.</div>
                        <?php endif; ?>
                        <?php while ($row = mysqli_fetch_assoc($kategori)): ?>
                            <?php $percent = ($totalResep > 0) ? max(6, round(((int)$row['total'] / (int)$totalResep) * 100)) : 6; ?>
                            <div>
                                <div class="flex justify-between mb-2">
                                    <span class="font-bold"><?= e($row['nama_kategori']); ?></span>
                                    <span class="text-sm text-gray-500"><?= (int)$row['total']; ?> resep</span>
                                </div>
                                <div class="progress-track"><div class="progress-bar" style="width: <?= $percent; ?>%"></div></div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <div class="card-panel card-panel-pad">
                    <p class="eyebrow">Aksi Cepat</p>
                    <h2 class="text-2xl font-black mb-4">Menu Admin</h2>
                    <div class="quick-grid">
                        <a href="user.php" class="quick-action">User</a>
                        <a href="kategori.php" class="quick-action">Kategori</a>
                        <a href="resep.php" class="quick-action">Resep</a>
                        <a href="../migrasi_password.php" class="quick-action">Password</a>
                    </div>
                </div>
            </section>
        </div>
    </main>
</div>
</body>
</html>
