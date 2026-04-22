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

header('Content-Type: application/json');

// DO NOT hide errors while debugging
// ini_set('display_errors', 0);
// error_reporting(0);

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

// Debug logging
file_put_contents('debug_session.log', date('Y-m-d H:i:s') . ' - Received: ' . $raw . PHP_EOL, FILE_APPEND);

if (!$data || !isset($data['user'])) {
    file_put_contents('debug_session.log', date('Y-m-d H:i:s') . ' - ERROR: Invalid data' . PHP_EOL, FILE_APPEND);
    echo json_encode([
        "success" => false,
        "error" => "Invalid data received"
    ]);
    exit;
}


$_SESSION['user'] = [
    'id' => $data['user']['user_id'] ?? $data['user']['id'] ?? null,
    'name' => $data['user']['name'] ?? $data['user']['full_name'] ?? '',
    'email' => $data['user']['email'] ?? '',
    'role' => $data['user']['role'] ?? '',
    'username' => $data['user']['username'] ?? ''
];

$_SESSION['token'] = $data['token'] ?? '';

echo json_encode([
    "success" => true,
    "session" => $_SESSION['user'],
    "token" => $_SESSION['token']
]);
