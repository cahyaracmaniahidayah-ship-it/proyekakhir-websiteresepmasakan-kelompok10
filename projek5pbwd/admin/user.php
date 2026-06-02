<?php
include '../config/koneksi.php';
require_admin('../auth/login.php', '../index.php');

$query = mysqli_query($conn, "SELECT * FROM users ORDER BY id_user DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<title>Kelola User</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="../assets/css/app.css">
</head>

<body class="bg-gray-100">

<div class="max-w-6xl mx-auto py-10 px-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Kelola User</h1>
        <div class="flex gap-4">
            <a href="../migrasi_password.php" class="text-orange-500">Migrasi Password</a>
            <a href="dashboard.php" class="text-orange-500">Kembali Dashboard</a>
        </div>
    </div>

    <?php show_flash(); ?>

    <table class="w-full table-card bg-white rounded-xl overflow-hidden shadow">
        <thead>
            <tr class="bg-orange-500 text-white">
                <th class="p-4">ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Dibuat</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($query)): ?>
                <tr class="border-b text-center">
                    <td class="p-4"><?= (int)$row['id_user']; ?></td>
                    <td><?= e($row['nama']); ?></td>
                    <td><?= e($row['email']); ?></td>
                    <td><span class="px-3 py-1 rounded-full <?= $row['role'] === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-700'; ?>"><?= e($row['role']); ?></span></td>
                    <td><?= e($row['created_at']); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
