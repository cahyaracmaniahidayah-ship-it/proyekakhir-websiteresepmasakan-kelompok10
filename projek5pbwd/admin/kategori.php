<?php
include '../config/koneksi.php';
require_admin('../auth/login.php', '../index.php');

if (isset($_POST['tambah'])) {
    $nama = trim($_POST['nama_kategori'] ?? '');

    if ($nama === '') {
        set_flash('error', 'Nama kategori wajib diisi.');
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO kategori (nama_kategori) VALUES (?)");
        mysqli_stmt_bind_param($stmt, 's', $nama);

        if (mysqli_stmt_execute($stmt)) {
            log_activity($conn, 'Menambahkan kategori ' . $nama);
            set_flash('success', 'Kategori berhasil ditambahkan.');
        } else {
            set_flash('error', 'Kategori gagal ditambahkan.');
        }
        mysqli_stmt_close($stmt);
    }

    header('Location: kategori.php');
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];

    if (mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori=$id")) {
        log_activity($conn, 'Menghapus kategori');
        set_flash('success', 'Kategori berhasil dihapus.');
    } else {
        set_flash('error', 'Kategori gagal dihapus karena masih digunakan resep.');
    }

    header('Location: kategori.php');
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id_kategori DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<title>Kelola Kategori</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="../assets/css/app.css">
</head>

<body class="bg-gray-100">

<div class="max-w-5xl mx-auto py-10 px-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Kelola Kategori</h1>
        <a href="dashboard.php" class="text-orange-500">Kembali Dashboard</a>
    </div>

    <?php show_flash(); ?>

    <form method="POST" class="flex gap-3 mb-6">
        <input type="text" name="nama_kategori" placeholder="Nama Kategori" required class="border p-3 rounded w-full">
        <button name="tambah" class="bg-orange-500 text-white px-6 rounded">Tambah</button>
    </form>

    <table class="w-full table-card bg-white shadow rounded overflow-hidden">
        <tr class="bg-orange-500 text-white">
            <th class="p-3">ID</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($query)): ?>
            <tr class="border-b text-center">
                <td class="p-3"><?= (int)$row['id_kategori']; ?></td>
                <td><?= e($row['nama_kategori']); ?></td>
                <td>
                    <a href="?hapus=<?= (int)$row['id_kategori']; ?>" onclick="return confirm('Hapus kategori?')" class="text-red-500">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
