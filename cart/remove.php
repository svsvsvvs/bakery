<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user'])) {
    header('Location: ../index.php?login_required=1');
    exit;
}

$cartItemId = (int)($_POST['cart_item_id'] ?? 0);

if ($cartItemId > 0) {
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE id = ?");
    $stmt->execute([$cartItemId]);
}

header('Location: ../cart/index.php?removed=1');
exit;