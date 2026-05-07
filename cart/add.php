<?php if (isset($_GET['cart_error']) && $_GET['cart_error'] === 'invalid_product'): ?>
    <p>Некорректный товар для добавления в корзину</p>
<?php endif; ?>

<?php if (isset($_GET['cart_error']) && $_GET['cart_error'] === 'not_found'): ?>
    <p>Такого товара не существует</p>
<?php endif; ?>

<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user'])) {
    header('Location: ../index.php?login_required=1');
    exit;
}

$userId = $_SESSION['user']['id'];
$productId = (int)($_POST['product_id'] ?? 0);

if ($productId <= 0) {
    header('Location: ../pages/catalog.php?cart_error=invalid_product');
    exit;
}

/* Проверка: существует ли товар */
$stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: ../pages/catalog.php?cart_error=not_found');
    exit;
}

/* Ищем корзину пользователя */
$stmt = $pdo->prepare("SELECT * FROM carts WHERE user_id = ?");
$stmt->execute([$userId]);
$cart = $stmt->fetch(PDO::FETCH_ASSOC);

/* Если корзины нет — создаём */
if (!$cart) {
    $stmt = $pdo->prepare("INSERT INTO carts (user_id) VALUES (?)");
    $stmt->execute([$userId]);
    $cartId = $pdo->lastInsertId();
} else {
    $cartId = $cart['id'];
}

/* Проверяем, есть ли товар в корзине */
$stmt = $pdo->prepare("SELECT * FROM cart_items WHERE cart_id = ? AND product_id = ?");
$stmt->execute([$cartId, $productId]);
$cartItem = $stmt->fetch(PDO::FETCH_ASSOC);

if ($cartItem) {
    $stmt = $pdo->prepare("UPDATE cart_items SET quantity = quantity + 1 WHERE id = ?");
    $stmt->execute([$cartItem['id']]);
} else {
    $stmt = $pdo->prepare("INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (?, ?, 1)");
    $stmt->execute([$cartId, $productId]);
}

header('Location: ../cart/index.php?added=1');
exit;