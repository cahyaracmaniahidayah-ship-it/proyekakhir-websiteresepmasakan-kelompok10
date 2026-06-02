<?php
include '../config/koneksi.php';

if (isset($_SESSION['id_user'])) {
    if (($_SESSION['role'] ?? '') === 'admin') {
        header('Location: ../admin/dashboard.php');
    } else {
        header('Location: ../user/dashboard.php');
    }
    exit;
}

if (isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    $loginValid = false;

    if ($data) {
        $storedPassword = $data['password'];

        if (password_verify($password, $storedPassword)) {
            $loginValid = true;
        } elseif ((password_get_info($storedPassword)['algo'] ?? 0) === 0 && hash_equals($storedPassword, $password)) {
            $loginValid = true;
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $update = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id_user = ?");
            mysqli_stmt_bind_param($update, 'si', $newHash, $data['id_user']);
            mysqli_stmt_execute($update);
            mysqli_stmt_close($update);
        }
    }

    if ($loginValid) {
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        log_activity($conn, 'Login ke aplikasi');
        set_flash('success', 'Login berhasil. Selamat datang, ' . $data['nama'] . '!');

        if ($data['role'] === 'admin') {
            header('Location: ../admin/dashboard.php');
        } else {
            header('Location: ../user/dashboard.php');
        }
        exit;
    }

    $error = 'Email atau password salah!';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="bg-orange-50">
<div class="auth-layout">
    <div class="auth-card">
        <div class="text-center mb-7">
            <a href="../index.php" class="logo-mark mx-auto mb-4">RK</a>
            <p class="eyebrow">Masuk Akun</p>
            <h1 class="text-4xl font-black tracking-tight mt-2">Selamat datang lagi</h1>
            <p class="text-gray-500 mt-2">Login untuk menyimpan favorit dan mengelola resepmu.</p>
        </div>

        <?php show_flash(); ?>

        <?php if (isset($error)): ?>
            <div class="app-alert app-alert-error"><span>!</span><span><?= e($error); ?></span></div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label>Email</label>
                <input type="email" name="email" required class="w-full p-4" value="<?= e($_POST['email'] ?? ''); ?>" placeholder="nama@email.com">
            </div>

            <div>
                <label>Password</label>
                <input type="password" name="password" required class="w-full p-4" placeholder="Masukkan password">
            </div>

            <button type="submit" name="login" class="w-full bg-orange-500 text-white py-4 rounded-xl">Masuk</button>
        </form>

        <div class="text-center mt-6 space-y-2">
            <p>Belum punya akun? <a href="../register.php" class="text-orange-500 font-black">Daftar</a></p>
            <a href="../index.php" class="text-gray-500 text-sm font-semibold">Kembali ke beranda</a>
        </div>
    </div>
</div>
</body>
</html>
