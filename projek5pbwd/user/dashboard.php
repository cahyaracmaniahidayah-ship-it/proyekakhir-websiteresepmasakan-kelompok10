<?php
include '../config/koneksi.php';
require_login('../auth/login.php');

$id_user = (int)$_SESSION['id_user'];
$totalResep = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM resep WHERE id_user=$id_user"))['total'];
$totalFavorit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM favorit WHERE id_user=$id_user"))['total'];
$totalAktivitas = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM aktivitas WHERE id_user=$id_user"))['total'];
$totalDisukai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM favorit f JOIN resep r ON f.id_resep=r.id_resep WHERE r.id_user=$id_user"))['total'];

$resepSaya = mysqli_query($conn, "
SELECT r.*, (SELECT COUNT(*) FROM favorit f WHERE f.id_resep = r.id_resep) AS total_favorit
FROM resep r
WHERE r.id_user=$id_user
ORDER BY r.tanggal_upload DESC
LIMIT 5
");

$aktivitas = mysqli_query($conn, "
SELECT a.*, r.judul_resep
FROM aktivitas a
LEFT JOIN resep r ON a.id_resep = r.id_resep
WHERE a.id_user=$id_user
ORDER BY a.created_at DESC
LIMIT 8
");

$populer = mysqli_query($conn, "
SELECT r.id_resep, r.judul_resep, r.foto, u.nama,
       (SELECT COUNT(*) FROM favorit f WHERE f.id_resep = r.id_resep) AS total_favorit
FROM resep r
JOIN users u ON u.id_user = r.id_user
ORDER BY total_favorit DESC, r.tanggal_upload DESC
LIMIT 4
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard User</title>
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
                    <div class="logo-subtitle">Ruang Pengguna</div>
                </div>
            </div>
        </div>
        <nav>
            <a href="dashboard.php" class="nav-item active">Dashboard</a>
            <a href="tambah_resep.php" class="nav-item">Tambah Resep</a>
            <a href="resep_saya.php" class="nav-item">Resep Saya</a>
            <a href="favorit.php" class="nav-item">Favorit</a>
            <a href="../aktivitas.php" class="nav-item">Aktivitas</a>
            <a href="../index.php" class="nav-item">Beranda</a>
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <a href="../admin/dashboard.php" class="nav-item">Admin</a>
            <?php endif; ?>
            <a href="../logout.php" class="nav-item nav-danger">Logout</a>
        </nav>
    </aside>

    <main class="app-main">
        <header class="topbar">
            <div>
                <p class="eyebrow">Dashboard User</p>
                <h1 class="text-3xl md:text-4xl font-black tracking-tight">Halo, <?= e($_SESSION['nama']); ?></h1>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="../index.php" class="bg-white px-5 py-3 rounded-xl">Beranda</a>
                <a href="tambah_resep.php" class="bg-orange-500 text-white px-5 py-3 rounded-xl">Tambah Resep</a>
            </div>
        </header>

        <div class="page-container">
            <?php show_flash(); ?>

            <section class="hero-panel mb-8">
                <div class="relative z-10 grid lg:grid-cols-3 gap-6 items-center">
                    <div class="lg:col-span-2">
                        <p class="eyebrow">Ruang Masakmu</p>
                        <h2 class="hero-title mt-2">Kelola <span class="accent">resep favorit</span> dan kreasimu.</h2>
                        <p class="mt-4 text-gray-600 max-w-2xl">Tambahkan resep baru, pantau resep yang paling disukai, dan simpan inspirasi masakan favorit dalam satu dashboard.</p>
                    </div>
                    <div class="card-panel card-panel-pad">
                        <p class="stat-label">Total disukai pengguna lain</p>
                        <div class="flex items-end justify-between mt-3">
                            <span class="stat-number"><?= (int)$totalDisukai; ?></span>
                            <span class="stat-icon">FV</span>
                        </div>
                        <a href="resep_saya.php" class="inline-flex mt-5 text-orange-500 font-bold">Kelola resep saya</a>
                    </div>
                </div>
            </section>

            <section class="grid md:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">
                <div class="stat-card"><div class="flex justify-between items-start"><div><p class="stat-label">Resep Saya</p><h3 class="stat-number mt-3"><?= (int)$totalResep; ?></h3></div><span class="stat-icon">RS</span></div></div>
                <div class="stat-card"><div class="flex justify-between items-start"><div><p class="stat-label">Favorit Saya</p><h3 class="stat-number mt-3"><?= (int)$totalFavorit; ?></h3></div><span class="stat-icon">FV</span></div></div>
                <div class="stat-card"><div class="flex justify-between items-start"><div><p class="stat-label">Aktivitas</p><h3 class="stat-number mt-3"><?= (int)$totalAktivitas; ?></h3></div><span class="stat-icon">AK</span></div></div>
                <div class="stat-card"><div class="flex justify-between items-start"><div><p class="stat-label">Disukai</p><h3 class="stat-number mt-3"><?= (int)$totalDisukai; ?></h3></div><span class="stat-icon">DS</span></div></div>
            </section>

            <section class="grid xl:grid-cols-3 gap-6">
                <div class="xl:col-span-2 card-panel card-panel-pad">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <p class="eyebrow">Karyamu</p>
                            <h2 class="text-2xl font-black">Resep Terbaru Saya</h2>
                        </div>
                        <a href="resep_saya.php" class="text-orange-500 font-bold">Kelola</a>
                    </div>
                    <div class="space-y-4">
                        <?php if (mysqli_num_rows($resepSaya) === 0): ?>
                            <div class="empty-state">
                                <div class="text-4xl mb-2"></div>
                                Kamu belum menambahkan resep. Mulai bagikan masakan pertamamu!
                                <div><a href="tambah_resep.php" class="inline-flex mt-4 bg-orange-500 text-white px-5 py-3 rounded-xl">Tambah Resep</a></div>
                            </div>
                        <?php endif; ?>
                        <?php while ($row = mysqli_fetch_assoc($resepSaya)): ?>
                            <?php $percent = min(100, max(8, ((int)$row['total_favorit']) * 25)); ?>
                            <div class="flex flex-col md:flex-row md:items-center gap-4 p-3 rounded-2xl hover:bg-orange-50">
                                <img src="<?= e(recipe_image($row['foto'], '../')); ?>" class="food-thumb-sm" loading="lazy" alt="<?= e($row['judul_resep']); ?>">
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                                        <div>
                                            <h3 class="font-black text-lg truncate"><?= e($row['judul_resep']); ?></h3>
                                            <p class="text-sm text-gray-500">Upload: <?= e($row['tanggal_upload']); ?></p>
                                        </div>
                                        <span class="badge"><?= (int)$row['total_favorit']; ?> favorit</span>
                                    </div>
                                    <div class="progress-track mt-3"><div class="progress-bar" style="width: <?= $percent; ?>%"></div></div>
                                </div>
                                <div class="flex gap-2">
                                    <a href="../detail_resep.php?id=<?= (int)$row['id_resep']; ?>" class="text-orange-500 font-bold">Detail</a>
                                    <a href="edit_resep.php?id=<?= (int)$row['id_resep']; ?>" class="text-blue-500 font-bold">Edit</a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <div class="card-panel card-panel-pad">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <p class="eyebrow">Riwayat</p>
                            <h2 class="text-2xl font-black">Aktivitas Saya</h2>
                        </div>
                        <a href="../aktivitas.php" class="text-orange-500 font-bold">Semua</a>
                    </div>
                    <?php if (mysqli_num_rows($aktivitas) === 0): ?>
                        <div class="empty-state">Belum ada aktivitas.</div>
                    <?php endif; ?>
                    <?php while ($row = mysqli_fetch_assoc($aktivitas)): ?>
                        <div class="activity-item">
                            <p class="font-semibold"><?= e($row['aktivitas']); ?></p>
                            <?php if (!empty($row['judul_resep'])): ?>
                                <p class="text-sm text-gray-500"><?= e($row['judul_resep']); ?></p>
                            <?php endif; ?>
                            <p class="text-xs text-gray-500 mt-1"><?= e($row['created_at']); ?></p>
                        </div>
                    <?php endwhile; ?>
                </div>
            </section>

            <section class="card-panel card-panel-pad mt-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <p class="eyebrow">Inspirasi</p>
                        <h2 class="text-2xl font-black">Rekomendasi Resep Populer</h2>
                    </div>
                    <a href="../resep.php?sort=populer" class="text-orange-500 font-bold">Lihat semua</a>
                </div>
                <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-5">
                    <?php while ($row = mysqli_fetch_assoc($populer)): ?>
                        <a href="../detail_resep.php?id=<?= (int)$row['id_resep']; ?>" class="recipe-card block">
                            <img src="<?= e(recipe_image($row['foto'], '../')); ?>" class="food-thumb h-36" loading="lazy" alt="<?= e($row['judul_resep']); ?>">
                            <div class="p-4">
                                <h3 class="font-black text-lg"><?= e($row['judul_resep']); ?></h3>
                                <p class="text-sm text-gray-500">Oleh <?= e($row['nama']); ?></p>
                                <span class="badge mt-3"><?= (int)$row['total_favorit']; ?> favorit</span>
                            </div>
                        </a>
                    <?php endwhile; ?>
                </div>
            </section>
        </div>
    </main>
</div>
</body>
</html>
