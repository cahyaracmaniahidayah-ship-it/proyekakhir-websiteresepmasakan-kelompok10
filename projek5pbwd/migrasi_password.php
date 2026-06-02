<?php
include 'config/koneksi.php';
require_admin('auth/login.php', 'index.php');

$result = mysqli_query($conn, "SELECT id_user, password FROM users");
$total = 0;
$updated = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $total++;
    $info = password_get_info($row['password']);

    if (($info['algo'] ?? 0) === 0) {
        $hash = password_hash($row['password'], PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "UPDATE users SET password=? WHERE id_user=?");
        mysqli_stmt_bind_param($stmt, 'si', $hash, $row['id_user']);
        if (mysqli_stmt_execute($stmt)) {
            $updated++;
        }
        mysqli_stmt_close($stmt);
    }
}

log_activity($conn, 'Menjalankan migrasi password user');
set_flash('success', "Migrasi selesai. $updated dari $total password lama berhasil di-hash.");
header('Location: admin/user.php');
exit;
