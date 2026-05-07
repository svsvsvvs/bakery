<?php
session_start();
require_once '../config/db.php';

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($name === '' || $phone === '' || $password === '') {
    header('Location: ../index.php?register_error=empty');
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE phone = ?");
$stmt->execute([$phone]);

if ($stmt->fetch()) {
    header('Location: ../index.php?register_error=exists');
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (name, phone, password) VALUES (?, ?, ?)");
$stmt->execute([$name, $phone, $hashedPassword]);

header('Location: ../index.php?register_success=1');
exit;