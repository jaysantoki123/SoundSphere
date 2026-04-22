<?php
session_set_cookie_params([
    'lifetime' => 30 * 24 * 60 * 60, // 30 days
    'path' => '/',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax'
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'artist') {
    header("Location: ../login.php");
    exit();
}
?>
