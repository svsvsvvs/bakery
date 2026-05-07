<?php
session_start();
require_once '../config/db.php';

$phone = trim($_POST['phone'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($phone === '' || $password === '') {
    header('Location: ../index.php?login_error=empty');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE phone = ?");
$stmt->execute([$phone]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: ../index.php?login_error=notfound');
    exit;
}

if (!password_verify($password, $user['password'])) {
    header('Location: ../index.php?login_error=wrong');
    exit;
}

$_SESSION['user'] = [
    'id' => $user['id'],
    'name' => $user['name'],
    'phone' => $user['phone']
];

header('Location: ../index.php?login_success=1');
exit;