<?php
include 'config/koneksi.php';

$id_user = (int)($_SESSION['id_user'] ?? 0);

$resep = mysqli_query($conn, "
SELECT
    r.*,
    u.nama,
    COALESCE(k.nama_kategori, 'Tanpa Kategori') AS nama_kategori,
    (SELECT COUNT(*) FROM favorit f WHERE f.id_resep = r.id_resep) AS total_favorit,
    (SELECT COUNT(*) FROM favorit f WHERE f.id_resep = r.id_resep AND f.id_user = $id_user) AS sudah_favorit
FROM resep r
JOIN users u ON r.id_user = u.id_user
LEFT JOIN kategori k ON r.id_kategori = k.id_kategori
ORDER BY r.tanggal_upload DESC
");

$populer = mysqli_query($conn, "
SELECT
    r.id_resep,
    r.judul_resep,
    r.foto,
    u.nama,
    (SELECT COUNT(*) FROM favorit f WHERE f.id_resep = r.id_resep) AS total_favorit
FROM resep r
JOIN users u ON r.id_user = u.id_user
ORDER BY total_favorit DESC, r.tanggal_upload DESC
LIMIT 4
");

$totalResep = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM resep"))['total'];
$totalUser = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$totalFavorit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM favorit"))['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ResepKita</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/css/app.css">
</head>

<body class="bg-gray-100">
<div class="app-shell">
    <aside class="app-sidebar">
        <div class="brand-card mb-5">
            <div class="brand-line">
                <span class="logo-mark">RK</span>
                <div>
                    <div class="logo-title">ResepKita</div>
                    <div class="logo-subtitle">Komunitas Resep</div>
                </div>
            </div>
        </div>

        <nav>
            <a href="index.php" class="nav-item active">Jelajah</a>
            <a href="#populer" class="nav-item">Resep Populer</a>
            <a href="aktivitas.php" class="nav-item">Aktivitas</a>
            <a href="user/favorit.php" class="nav-item">Koleksi Resep</a>
            <a href="user/dashboard.php" class="nav-item">Dashboard User</a>
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <a href="admin/dashboard.php" class="nav-item">Dashboard Admin</a>
            <?php endif; ?>
            <hr class="my-4 border-t">
            <?php if (isset($_SESSION['id_user'])): ?>
                <div class="p-3 text-sm text-gray-600">Login sebagai <b><?= e($_SESSION['nama']); ?></b></div>
                <a href="logout.php" class="nav-item nav-danger">Logout</a>
            <?php else: ?>
                <a href="auth/login.php" class="nav-item">Login</a>
                <a href="register.php" class="nav-item">Register</a>
            <?php endif; ?>
        </nav>
    </aside>

    <main class="app-main">
        <header class="topbar">
            <div class="hidden md:block">
                <p class="eyebrow">Selamat Datang</p>
                <h2 class="font-black text-xl">Temukan inspirasi masak hari ini</h2>
            </div>
            <div class="flex items-center gap-3 ml-auto">
                <?php if (isset($_SESSION['id_user'])): ?>
                    <a href="user/dashboard.php" class="pill badge-dark"><?= e($_SESSION['nama']); ?></a>
                    <a href="user/tambah_resep.php" class="bg-orange-500 text-white px-5 py-3 rounded-xl">Tambah Resep</a>
                <?php else: ?>
                    <a href="auth/login.php" class="bg-white px-5 py-3 rounded-xl">Login</a>
                    <a href="register.php" class="bg-orange-500 text-white px-5 py-3 rounded-xl">Daftar</a>
                <?php endif; ?>
            </div>
        </header>

        <div class="page-container">
            <?php show_flash(); ?>

            <section class="hero-panel mb-8">
                <div class="relative z-10 grid lg:grid-cols-2 gap-8 items-center">
                    <div>
                        <p class="eyebrow">ResepKita</p>
                        <h1 class="hero-title mt-3">Masak enak, <span class="accent">simpan favorit,</span> bagikan resep.</h1>
                        <p class="text-gray-600 mt-5 text-lg max-w-2xl">Jelajahi resep rumahan, lihat resep populer, dan bangun koleksi masakan favoritmu dengan tampilan baru yang lebih rapi.</p>
                        <form action="resep.php" method="GET" class="hero-search">
                            <input type="text" name="keyword" placeholder="Cari resep, bahan, kategori, atau pengguna..." class="w-full p-4">
                            <button class="bg-orange-500 text-white px-8 py-4 rounded-xl">Cari</button>
                        </form>
                    </div>
                    <div class="simple-visual">
                        <div class="simple-visual-card mb-3">
                            <p class="font-bold">Cari resep lebih cepat</p>
                            <p class="text-sm text-gray-500 mt-1">Gunakan kata kunci, kategori, atau nama pembuat resep.</p>
                        </div>
                        <div class="simple-visual-card mb-3">
                            <p class="font-bold">Simpan favorit</p>
                            <p class="text-sm text-gray-500 mt-1">Tandai resep yang ingin kamu coba lagi nanti.</p>
                        </div>
                        <div class="simple-visual-card">
                            <p class="font-bold">Bagikan resep sendiri</p>
                            <p class="text-sm text-gray-500 mt-1">Tambahkan bahan, langkah, dan gambar resep dengan rapi.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid md:grid-cols-3 gap-5 mb-8">
                <div class="stat-card"><div class="flex justify-between items-start"><div><p class="stat-label">Total Resep</p><h3 class="stat-number mt-3"><?= (int)$totalResep; ?></h3></div><span class="stat-icon">RS</span></div></div>
                <div class="stat-card"><div class="flex justify-between items-start"><div><p class="stat-label">Pengguna</p><h3 class="stat-number mt-3"><?= (int)$totalUser; ?></h3></div><span class="stat-icon">US</span></div></div>
                <div class="stat-card"><div class="flex justify-between items-start"><div><p class="stat-label">Favorit</p><h3 class="stat-number mt-3"><?= (int)$totalFavorit; ?></h3></div><span class="stat-icon">FV</span></div></div>
            </section>

            <section id="populer" class="mb-10">
                <div class="page-header">
                    <div>
                        <p class="eyebrow">Paling Disukai</p>
                        <h2 class="text-3xl font-black">Resep Populer</h2>
                    </div>
                    <a href="resep.php?sort=populer" class="text-orange-500 font-bold">Lihat Semua</a>
                </div>

                <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6">
                    <?php if (mysqli_num_rows($populer) === 0): ?>
                        <div class="empty-state md:col-span-2 xl:col-span-4">Belum ada resep populer.</div>
                    <?php endif; ?>
                    <?php while ($row = mysqli_fetch_assoc($populer)): ?>
                        <a href="detail_resep.php?id=<?= (int)$row['id_resep']; ?>" class="recipe-card block">
                            <img src="<?= e(recipe_image($row['foto'])); ?>" class="food-thumb h-40" loading="lazy" alt="<?= e($row['judul_resep']); ?>">
                            <div class="p-4">
                                <h3 class="font-black text-lg"><?= e($row['judul_resep']); ?></h3>
                                <p class="text-sm text-gray-500 mt-1">Oleh <?= e($row['nama']); ?></p>
                                <div class="flex justify-between items-center mt-4">
                                    <span class="badge"><?= (int)$row['total_favorit']; ?> favorit</span>
                                    <span class="text-orange-500 font-bold">Detail</span>
                                </div>
                            </div>
                        </a>
                    <?php endwhile; ?>
                </div>
            </section>

            <section class="mb-16">
                <div class="page-header">
                    <div>
                        <p class="eyebrow">Baru Ditambahkan</p>
                        <h2 class="text-3xl font-black">Resep Terbaru</h2>
                    </div>
                    <a href="resep.php" class="text-orange-500 font-bold">Cari Resep</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
                    <?php if (mysqli_num_rows($resep) === 0): ?>
                        <div class="empty-state md:col-span-2 xl:col-span-4">Belum ada resep.</div>
                    <?php endif; ?>
                    <?php while ($row = mysqli_fetch_assoc($resep)): ?>
                        <div class="recipe-card">
                            <img src="<?= e(recipe_image($row['foto'])); ?>" class="food-thumb h-52" loading="lazy" alt="<?= e($row['judul_resep']); ?>">
                            <div class="p-5">
                                <span class="badge mb-3"><?= e($row['nama_kategori']); ?></span>
                                <h3 class="font-black text-xl leading-tight"><?= e($row['judul_resep']); ?></h3>
                                <p class="text-sm text-gray-500 mt-2">Oleh <?= e($row['nama']); ?></p>
                                <p class="text-sm text-gray-600 mt-3"><?= (int)$row['total_favorit']; ?> favorit</p>

                                <div class="flex items-center justify-between mt-4 gap-2">
                                    <a href="detail_resep.php?id=<?= (int)$row['id_resep']; ?>" class="text-orange-500 font-black">Lihat Resep</a>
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
            </section>
        </div>
    </main>
</div>
</body>
</html>
