<?php
session_start();
$_SESSION = [];
session_destroy();
session_start();
$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Logout berhasil.'
];
header('Location: auth/login.php');
exit;
