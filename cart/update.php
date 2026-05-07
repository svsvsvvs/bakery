<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user'])) {
    header('Location: ../index.php?login_required=1');
    exit;
}

$cartItemId = (int)($_POST['cart_item_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 1);

if ($cartItemId <= 0) {
    header('Location: ../cart/index.php?update_error=1');
    exit;
}

if ($quantity < 1) {
    $quantity = 1;
}

$stmt = $pdo->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
$stmt->execute([$quantity, $cartItemId]);

header('Location: ../cart/index.php?updated=1');
exit;