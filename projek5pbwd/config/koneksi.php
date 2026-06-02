<?php
if (function_exists('mysqli_report')) {
    mysqli_report(MYSQLI_REPORT_OFF);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "resepkita";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Database Gagal : " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}


if (!function_exists('table_exists')) {
    function table_exists($conn, $table) {
        $table = (string)$table;

        if (!preg_match('/^[a-zA-Z0-9_]+$/', $table)) {
            return false;
        }

        $safeTable = mysqli_real_escape_string($conn, $table);
        $result = @mysqli_query($conn, "SHOW TABLES LIKE '$safeTable'");

        return $result && mysqli_num_rows($result) > 0;
    }
}

if (!function_exists('set_flash')) {
    function set_flash($type, $message) {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }
}

if (!function_exists('show_flash')) {
    function show_flash() {
        if (!isset($_SESSION['flash'])) {
            return;
        }

        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);

        $isSuccess = ($flash['type'] === 'success');
        $class = $isSuccess ? 'app-alert app-alert-success' : 'app-alert app-alert-error';
        $icon = $isSuccess ? 'OK' : '!';

        echo '<div class="'.$class.'"><span>'.$icon.'</span><span>'.e($flash['message']).'</span></div>';
    }
}

if (!function_exists('require_login')) {
    function require_login($loginPath = 'auth/login.php') {
        if (!isset($_SESSION['id_user'])) {
            set_flash('error', 'Silakan login terlebih dahulu.');
            header('Location: ' . $loginPath);
            exit;
        }
    }
}

if (!function_exists('require_admin')) {
    function require_admin($loginPath = '../auth/login.php', $homePath = '../index.php') {
        require_login($loginPath);

        if (($_SESSION['role'] ?? '') !== 'admin') {
            set_flash('error', 'Akses ditolak. Halaman ini hanya untuk admin.');
            header('Location: ' . $homePath);
            exit;
        }
    }
}

if (!function_exists('log_activity')) {
    function log_activity($conn, $aktivitas, $id_resep = null, $id_user = null) {
        $id_user = $id_user ?: ($_SESSION['id_user'] ?? null);

        if (!$id_user) {
            return;
        }

        $stmt = @mysqli_prepare($conn, "INSERT INTO aktivitas (id_user, id_resep, aktivitas) VALUES (?, ?, ?)");
        if (!$stmt) {
            return;
        }

        if ($id_resep === null || $id_resep === '') {
            $id_resep = null;
        } else {
            $id_resep = (int)$id_resep;
        }

        $id_user = (int)$id_user;
        mysqli_stmt_bind_param($stmt, 'iis', $id_user, $id_resep, $aktivitas);
        @mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

if (!function_exists('upload_recipe_image')) {
    function upload_recipe_image($fieldName, $uploadDir, &$error, $currentFile = 'default.jpg') {
        $error = '';

        if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
            return $currentFile ?: 'default.jpg';
        }

        $file = $_FILES[$fieldName];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $error = 'Upload gambar gagal. Coba ulangi.';
            return false;
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            $error = 'Ukuran gambar maksimal 2MB.';
            return false;
        }

        $info = @getimagesize($file['tmp_name']);
        if ($info === false) {
            $error = 'File yang diupload harus berupa gambar valid.';
            return false;
        }

        $allowedMime = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp'
        ];

        $mime = $info['mime'] ?? '';
        if (!isset($allowedMime[$mime])) {
            $error = 'Format gambar hanya boleh JPG, PNG, GIF, atau WEBP.';
            return false;
        }

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $extension = $allowedMime[$mime];
        try {
            $random = bin2hex(random_bytes(5));
        } catch (Exception $e) {
            $random = uniqid();
        }

        $newName = 'resep_' . date('YmdHis') . '_' . $random . '.' . $extension;
        $target = rtrim($uploadDir, '/\\') . DIRECTORY_SEPARATOR . $newName;

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            $error = 'Gambar tidak bisa disimpan ke folder assets/img.';
            return false;
        }

        return $newName;
    }
}



if (!function_exists('recipe_image')) {
    function recipe_image($filename, $basePath = '') {
        $name = basename((string)$filename);
        if ($name === '' || !is_file(__DIR__ . '/../assets/img/' . $name)) {
            $name = 'default.jpg';
        }

        $basePath = (string)$basePath;
        if ($basePath !== '' && substr($basePath, -1) !== '/') {
            $basePath .= '/';
        }

        return $basePath . 'assets/img/' . $name;
    }
}

if (!function_exists('delete_recipe_image')) {
    function delete_recipe_image($uploadDir, $filename) {
        $protected = ['default.jpg', 'nasigoreng.jpg', 'esteh.jpg', 'brownies.jpg', 'keripikpisang.jpg', 'ayambakar.jpg'];
        if (!$filename || in_array($filename, $protected, true)) {
            return;
        }

        $path = rtrim($uploadDir, '/\\') . DIRECTORY_SEPARATOR . basename($filename);
        if (is_file($path)) {
            unlink($path);
        }
    }
}

if (!function_exists('favorite_status')) {
    function favorite_status($conn, $id_resep, $id_user = null) {
        $id_user = $id_user ?: ($_SESSION['id_user'] ?? 0);
        if (!$id_user) {
            return false;
        }

        $id_resep = (int)$id_resep;
        $id_user = (int)$id_user;
        $query = mysqli_query($conn, "SELECT id_favorit FROM favorit WHERE id_user=$id_user AND id_resep=$id_resep LIMIT 1");
        return mysqli_num_rows($query) > 0;
    }
}
?>
