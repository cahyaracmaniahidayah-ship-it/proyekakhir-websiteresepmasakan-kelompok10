<?php
include 'config/koneksi.php';

$sql = "
CREATE TABLE IF NOT EXISTS komentar (
    id_komentar INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_resep INT NOT NULL,
    isi_komentar TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_komentar_user (id_user),
    INDEX idx_komentar_resep (id_resep),
    CONSTRAINT fk_komentar_user
        FOREIGN KEY (id_user) REFERENCES users(id_user)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_komentar_resep
        FOREIGN KEY (id_resep) REFERENCES resep(id_resep)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

$ok = mysqli_query($conn, $sql);

if ($ok) {
    mysqli_query($conn, "
        INSERT INTO komentar (id_user, id_resep, isi_komentar)
        SELECT 2, 1, 'Resepnya mudah diikuti, mungkin bisa ditambahkan tips agar nasi tidak menggumpal.'
        WHERE EXISTS (SELECT 1 FROM users WHERE id_user = 2)
          AND EXISTS (SELECT 1 FROM resep WHERE id_resep = 1)
          AND NOT EXISTS (SELECT 1 FROM komentar WHERE id_user = 2 AND id_resep = 1)
    ");

    mysqli_query($conn, "
        INSERT INTO komentar (id_user, id_resep, isi_komentar)
        SELECT 3, 1, 'Rasanya enak. Saya coba tambahkan sedikit cabai supaya lebih pedas.'
        WHERE EXISTS (SELECT 1 FROM users WHERE id_user = 3)
          AND EXISTS (SELECT 1 FROM resep WHERE id_resep = 1)
          AND NOT EXISTS (SELECT 1 FROM komentar WHERE id_user = 3 AND id_resep = 1)
    ");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Setup Komentar</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="bg-gray-100">
<div class="max-w-2xl mx-auto mt-12 card-panel card-panel-pad">
    <?php if ($ok): ?>
        <div class="app-alert app-alert-success"><span>OK</span><span>Tabel komentar berhasil dibuat/diaktifkan.</span></div>
        <p class="text-gray-600 mt-4">Sekarang kamu bisa membuka halaman detail resep tanpa error dan mencoba fitur komentar.</p>
        <a href="index.php" class="btn-primary inline-block mt-5">Kembali ke Beranda</a>
    <?php else: ?>
        <div class="app-alert app-alert-error"><span>!</span><span>Gagal membuat tabel komentar: <?= e(mysqli_error($conn)); ?></span></div>
        <p class="text-gray-600 mt-4">Pastikan tabel users dan resep sudah ada, lalu coba jalankan lagi.</p>
    <?php endif; ?>
</div>
</body>
</html>
