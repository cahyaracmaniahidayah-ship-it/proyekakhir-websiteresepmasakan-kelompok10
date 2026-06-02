<?php
include '../config/koneksi.php';
require_login('../auth/login.php');

$id_user = (int)$_SESSION['id_user'];
$id_resep = (int)($_POST['id_resep'] ?? $_GET['id_resep'] ?? 0);
$redirect = $_POST['redirect'] ?? $_SERVER['HTTP_REFERER'] ?? '../index.php';

if ($id_resep <= 0) {
    set_flash('error', 'Resep tidak valid.');
    header('Location: ' . $redirect);
    exit;
}

$resep = mysqli_fetch_assoc(mysqli_query($conn, "SELECT judul_resep FROM resep WHERE id_resep=$id_resep LIMIT 1"));
if (!$resep) {
    set_flash('error', 'Resep tidak ditemukan.');
    header('Location: ' . $redirect);
    exit;
}

$cek = mysqli_query($conn, "SELECT id_favorit FROM favorit WHERE id_user=$id_user AND id_resep=$id_resep LIMIT 1");

if (mysqli_num_rows($cek) > 0) {
    mysqli_query($conn, "DELETE FROM favorit WHERE id_user=$id_user AND id_resep=$id_resep");
    log_activity($conn, 'Menghapus ' . $resep['judul_resep'] . ' dari favorit', $id_resep);
    set_flash('success', 'Resep dihapus dari favorit.');
} else {
    mysqli_query($conn, "INSERT IGNORE INTO favorit (id_user, id_resep) VALUES ($id_user, $id_resep)");
    log_activity($conn, 'Menambahkan ' . $resep['judul_resep'] . ' ke favorit', $id_resep);
    set_flash('success', 'Resep ditambahkan ke favorit.');
}

header('Location: ' . $redirect);
exit;
