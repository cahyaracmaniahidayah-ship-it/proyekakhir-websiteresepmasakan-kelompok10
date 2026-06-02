<?php
include 'config/koneksi.php';

if (isset($_SESSION['id_user'])) {
    header('Location: user/dashboard.php');
    exit;
}

if (isset($_POST['register'])) {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || $email === '' || $password === '') {
        $error = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $cek = mysqli_prepare($conn, "SELECT id_user FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($cek, 's', $email);
        mysqli_stmt_execute($cek);
        $result = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($result) > 0) {
            $error = 'Email sudah terdaftar.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user';

            $stmt = mysqli_prepare($conn, "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, 'ssss', $nama, $email, $hash, $role);

            if (mysqli_stmt_execute($stmt)) {
                set_flash('success', 'Registrasi berhasil. Silakan login.');
                header('Location: auth/login.php');
                exit;
            }

            $error = 'Registrasi gagal. Coba lagi.';
            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($cek);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="bg-orange-50">
<div class="auth-layout">
    <div class="auth-card">
        <div class="text-center mb-7">
            <a href="index.php" class="logo-mark mx-auto mb-4">RK</a>
            <p class="eyebrow">Buat Akun</p>
            <h1 class="text-4xl font-black tracking-tight mt-2">Gabung ResepKita</h1>
            <p class="text-gray-500 mt-2">Daftar untuk menambahkan resep dan menyimpan favorit.</p>
        </div>

        <?php show_flash(); ?>

        <?php if (isset($error)): ?>
            <div class="app-alert app-alert-error"><span>!</span><span><?= e($error); ?></span></div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label>Nama</label>
                <input type="text" name="nama" required class="w-full p-4" value="<?= e($_POST['nama'] ?? ''); ?>" placeholder="Nama lengkap">
            </div>

            <div>
                <label>Email</label>
                <input type="email" name="email" required class="w-full p-4" value="<?= e($_POST['email'] ?? ''); ?>" placeholder="nama@email.com">
            </div>

            <div>
                <label>Password</label>
                <input type="password" name="password" required minlength="6" class="w-full p-4" placeholder="Minimal 6 karakter">
                <p class="form-hint mt-2">Gunakan minimal 6 karakter.</p>
            </div>

            <button type="submit" name="register" class="w-full bg-orange-500 text-white py-4 rounded-xl">Daftar</button>
        </form>

        <div class="text-center mt-6 space-y-2">
            <p>Sudah punya akun? <a href="auth/login.php" class="text-orange-500 font-black">Login</a></p>
            <a href="index.php" class="text-gray-500 text-sm font-semibold">Kembali ke beranda</a>
        </div>
    </div>
</div>
</body>
</html>
