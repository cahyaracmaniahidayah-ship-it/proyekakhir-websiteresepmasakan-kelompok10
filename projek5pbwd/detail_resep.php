<?php
include 'config/koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$id_user = (int)($_SESSION['id_user'] ?? 0);

if ($id <= 0) {
    set_flash('error', 'ID resep tidak valid.');
    header('Location: index.php');
    exit;
}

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
    WHERE r.id_resep = $id
    LIMIT 1
");

if (!$query) {
    error_log('Query detail_resep gagal: ' . mysqli_error($conn));
    set_flash('error', 'Detail resep belum bisa dibuka. Pastikan database sudah sesuai, lalu coba lagi.');
    header('Location: index.php');
    exit;
}

$data = mysqli_fetch_assoc($query);

if (!$data) {
    set_flash('error', 'Resep tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$foto = recipe_image($data['foto']);

function panjang_teks($text) {
    return function_exists('mb_strlen') ? mb_strlen($text, 'UTF-8') : strlen($text);
}

$komentar_table_ready = table_exists($conn, 'komentar');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_komentar'])) {
    if (!isset($_SESSION['id_user'])) {
        set_flash('error', 'Silakan login terlebih dahulu untuk memberi komentar atau saran.');
        header('Location: auth/login.php');
        exit;
    }

    if (!$komentar_table_ready) {
        set_flash('error', 'Fitur komentar belum aktif. Import file migrasi_komentar.sql atau migrasi_database.sql terlebih dahulu.');
        header('Location: detail_resep.php?id=' . $id . '#komentar');
        exit;
    }

    $isi_komentar = trim($_POST['isi_komentar'] ?? '');
    $panjang = panjang_teks($isi_komentar);

    if ($isi_komentar === '') {
        set_flash('error', 'Komentar atau saran wajib diisi.');
    } elseif ($panjang < 5) {
        set_flash('error', 'Komentar terlalu singkat. Minimal 5 karakter.');
    } elseif ($panjang > 700) {
        set_flash('error', 'Komentar terlalu panjang. Maksimal 700 karakter.');
    } else {
        $id_session = (int)$_SESSION['id_user'];
        $stmt = @mysqli_prepare($conn, "INSERT INTO komentar (id_user, id_resep, isi_komentar) VALUES (?, ?, ?)");

        if (!$stmt) {
            set_flash('error', 'Komentar gagal disimpan. Pastikan tabel komentar sudah dibuat dengan benar.');
        } else {
            mysqli_stmt_bind_param($stmt, 'iis', $id_session, $id, $isi_komentar);

            if (@mysqli_stmt_execute($stmt)) {
                log_activity($conn, 'Memberi komentar pada resep ' . $data['judul_resep'], $id);
                set_flash('success', 'Komentar atau saran berhasil dikirim.');
            } else {
                set_flash('error', 'Komentar gagal dikirim. Coba lagi.');
            }

            mysqli_stmt_close($stmt);
        }
    }

    header('Location: detail_resep.php?id=' . $id . '#komentar');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_komentar'])) {
    if (!isset($_SESSION['id_user'])) {
        set_flash('error', 'Silakan login terlebih dahulu.');
        header('Location: auth/login.php');
        exit;
    }

    if (!$komentar_table_ready) {
        set_flash('error', 'Fitur komentar belum aktif. Import file migrasi_komentar.sql atau migrasi_database.sql terlebih dahulu.');
        header('Location: detail_resep.php?id=' . $id . '#komentar');
        exit;
    }

    $id_komentar = (int)($_POST['id_komentar'] ?? 0);
    $id_session = (int)$_SESSION['id_user'];
    $role_session = $_SESSION['role'] ?? 'user';

    $cek = @mysqli_query($conn, "SELECT id_user FROM komentar WHERE id_komentar = $id_komentar AND id_resep = $id LIMIT 1");

    if (!$cek) {
        set_flash('error', 'Fitur komentar belum aktif. Jalankan migrasi_database.sql atau import ulang database.sql.');
    } else {
        $komentar_data = mysqli_fetch_assoc($cek);

        if (!$komentar_data) {
            set_flash('error', 'Komentar tidak ditemukan.');
        } elseif ((int)$komentar_data['id_user'] !== $id_session && $role_session !== 'admin') {
            set_flash('error', 'Kamu hanya bisa menghapus komentar milik sendiri.');
        } elseif (mysqli_query($conn, "DELETE FROM komentar WHERE id_komentar = $id_komentar AND id_resep = $id")) {
            log_activity($conn, 'Menghapus komentar pada resep ' . $data['judul_resep'], $id);
            set_flash('success', 'Komentar berhasil dihapus.');
        } else {
            set_flash('error', 'Komentar gagal dihapus.');
        }
    }

    header('Location: detail_resep.php?id=' . $id . '#komentar');
    exit;
}

$komentar_list = [];
$komentar_error = '';

if (!$komentar_table_ready) {
    $komentar_error = 'Fitur komentar belum aktif. Import file migrasi_komentar.sql atau migrasi_database.sql terlebih dahulu.';
} else {
    $komentar_query = @mysqli_query($conn, "
        SELECT k.id_komentar, k.id_user, k.isi_komentar, k.created_at, u.nama, u.role
        FROM komentar k
        JOIN users u ON k.id_user = u.id_user
        WHERE k.id_resep = $id
        ORDER BY k.created_at DESC, k.id_komentar DESC
    ");

    if (!$komentar_query) {
        $komentar_error = 'Komentar belum bisa ditampilkan. Periksa struktur tabel komentar.';
    } else {
        while ($row = mysqli_fetch_assoc($komentar_query)) {
            $komentar_list[] = $row;
        }
    }
}

if (isset($_SESSION['id_user'])) {
    log_activity($conn, 'Melihat resep ' . $data['judul_resep'], $id);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($data['judul_resep']); ?></title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="bg-gray-100">

<div class="max-w-4xl mx-auto mt-10 mb-10 card-panel card-panel-pad bg-white p-6 rounded-xl shadow">
    <?php show_flash(); ?>

    <a href="index.php" class="back-link">Kembali</a>

    <img src="<?= e($foto); ?>" class="detail-food-image mt-4" alt="<?= e($data['judul_resep']); ?>">

    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
        <div>
            <h1 class="text-3xl md:text-4xl font-bold mt-6"><?= e($data['judul_resep']); ?></h1>
            <p class="text-gray-500 mt-2">Kategori: <?= e($data['nama_kategori']); ?></p>
            <p class="text-gray-500">Oleh: <?= e($data['nama']); ?></p>
            <p class="text-gray-600 mt-2"><?= (int)$data['total_favorit']; ?> orang menyukai resep ini</p>
        </div>

        <div class="mt-6">
            <?php if (isset($_SESSION['id_user'])): ?>
                <form method="POST" action="user/toggle_favorit.php">
                    <input type="hidden" name="id_resep" value="<?= (int)$data['id_resep']; ?>">
                    <input type="hidden" name="redirect" value="<?= e($_SERVER['REQUEST_URI']); ?>">
                    <button class="px-5 py-3 rounded-lg <?= ((int)$data['sudah_favorit'] > 0) ? 'bg-red-100 text-red-600' : 'bg-orange-100 text-orange-600'; ?>">
                        <?= ((int)$data['sudah_favorit'] > 0) ? 'Hapus dari Favorit' : 'Tambah ke Favorit'; ?>
                    </button>
                </form>
            <?php else: ?>
                <a href="auth/login.php" class="inline-block px-5 py-3 rounded-lg bg-orange-100 text-orange-600">Login untuk Favorit</a>
            <?php endif; ?>
        </div>
    </div>

    <hr class="my-6">

    <h2 class="text-2xl font-bold mb-3">Bahan</h2>
    <p class="leading-8"><?= nl2br(e($data['bahan'])); ?></p>

    <h2 class="text-2xl font-bold mt-8 mb-3">Langkah</h2>
    <p class="leading-8"><?= nl2br(e($data['langkah'])); ?></p>

    <section id="komentar" class="comment-section mt-10 pt-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-5">
            <div>
                <p class="eyebrow">Masukan Pengguna</p>
                <h2 class="text-2xl font-black">Komentar & Saran</h2>
                <p class="text-gray-500 mt-1">Pengunjung yang sudah login bisa memberi masukan untuk resep ini.</p>
            </div>
            <span class="comment-count"><?= count($komentar_list); ?> komentar</span>
        </div>

        <?php if ($komentar_error): ?>
            <div class="app-alert app-alert-error"><span>!</span><span><?= e($komentar_error); ?></span></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['id_user'])): ?>
            <form method="POST" class="comment-form mb-6">
                <label for="isi_komentar">Tulis komentar atau saran</label>
                <textarea id="isi_komentar" name="isi_komentar" rows="4" maxlength="700" class="w-full border p-3 rounded" placeholder="Contoh: Resepnya sudah jelas, mungkin bisa ditambahkan tips agar bumbu lebih meresap." data-character-counter="komentar-counter" required></textarea>
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mt-3">
                    <p id="komentar-counter" class="form-hint">0/700 karakter</p>
                    <button type="submit" name="kirim_komentar" class="bg-orange-500 text-white px-6 py-3 rounded-lg">Kirim Komentar</button>
                </div>
            </form>
        <?php else: ?>
            <div class="comment-login mb-6">
                <div>
                    <h3 class="font-black text-lg">Ingin memberi masukan?</h3>
                    <p class="text-gray-500">Login terlebih dahulu agar komentar tercatat dengan nama akun kamu.</p>
                </div>
                <a href="auth/login.php" class="bg-orange-500 text-white px-5 py-3 rounded-lg">Login untuk Komentar</a>
            </div>
        <?php endif; ?>

        <div class="space-y-4">
            <?php if (!$komentar_error && count($komentar_list) === 0): ?>
                <div class="empty-state">Belum ada komentar. Jadilah yang pertama memberi saran untuk resep ini.</div>
            <?php endif; ?>

            <?php foreach ($komentar_list as $komentar): ?>
                <?php
                    $nama_komentar = trim($komentar['nama'] ?? 'User');
                    $inisial = strtoupper(substr($nama_komentar, 0, 1));
                    $bisa_hapus = isset($_SESSION['id_user']) && ((int)$komentar['id_user'] === (int)$_SESSION['id_user'] || ($_SESSION['role'] ?? '') === 'admin');
                    $tanggal = $komentar['created_at'] ? date('d M Y, H:i', strtotime($komentar['created_at'])) : '';
                ?>
                <article class="comment-card">
                    <div class="comment-avatar"><?= e($inisial); ?></div>
                    <div class="flex-1 min-w-0">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                            <div>
                                <h3 class="font-black"><?= e($nama_komentar); ?></h3>
                                <p class="comment-meta"><?= e($tanggal); ?><?= ($komentar['role'] === 'admin') ? ' • Admin' : ''; ?></p>
                            </div>
                            <?php if ($bisa_hapus): ?>
                                <form method="POST" onsubmit="return confirm('Hapus komentar ini?')">
                                    <input type="hidden" name="id_komentar" value="<?= (int)$komentar['id_komentar']; ?>">
                                    <button type="submit" name="hapus_komentar" class="btn-delete-comment">Hapus</button>
                                </form>
                            <?php endif; ?>
                        </div>
                        <p class="mt-3 leading-7"><?= nl2br(e($komentar['isi_komentar'])); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<script src="assets/js/app.js"></script>
</body>
</html>
