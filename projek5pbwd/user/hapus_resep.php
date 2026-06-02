<?php
include '../config/koneksi.php';
require_login('../auth/login.php');

$id = (int)($_GET['id'] ?? 0);
$id_user = (int)$_SESSION['id_user'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM resep WHERE id_resep=$id AND id_user=$id_user LIMIT 1"));

if (!$data) {
    set_flash('error', 'Resep tidak ditemukan atau bukan milik kamu.');
    header('Location: resep_saya.php');
    exit;
}

if (mysqli_query($conn, "DELETE FROM resep WHERE id_resep=$id AND id_user=$id_user")) {
    delete_recipe_image('../assets/img', $data['foto']);
    log_activity($conn, 'Menghapus resep ' . $data['judul_resep']);
    set_flash('success', 'Resep berhasil dihapus.');
} else {
    set_flash('error', 'Resep gagal dihapus.');
}

header('Location: resep_saya.php');
exit;
