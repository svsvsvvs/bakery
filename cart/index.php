<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user'])) {
    header('Location: ../index.php?login_required=1');
    exit;
}

$userId = $_SESSION['user']['id'];

/* Ищем корзину */
$stmt = $pdo->prepare("SELECT * FROM carts WHERE user_id = ?");
$stmt->execute([$userId]);
$cart = $stmt->fetch(PDO::FETCH_ASSOC);

$items = [];
$totalAmount = 0;

if ($cart) {
    $stmt = $pdo->prepare("
        SELECT cart_items.*, products.name, products.price, products.image
        FROM cart_items
        JOIN products ON cart_items.product_id = products.id
        WHERE cart_items.cart_id = ?
        ORDER BY cart_items.id DESC
    ");
    $stmt->execute([$cart['id']]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($items as $item) {
        $totalAmount += $item['price'] * $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина — Пудра</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <main class="cart-page">
        <div class="container">
            <h1 class="cart-page__title">Корзина</h1>

            <?php if ($items): ?>
                <div class="cart-page__list">
                    <?php foreach ($items as $item): ?>
                        <article class="cart-item">
                            <img
                                src="../assets/img/<?= htmlspecialchars($item['image']) ?>"
                                alt="<?= htmlspecialchars($item['name']) ?>"
                                class="cart-item__image"
                            >

                            <div class="cart-item__content">
                                <h3 class="cart-item__title">
                                    <?= htmlspecialchars($item['name']) ?>
                                </h3>

                                <p class="cart-item__price">
                                    Цена: <?= number_format($item['price'], 0, '.', ' ') ?>₽
                                </p>

                                <form action="../cart/update.php" method="POST" class="cart-item__form">
                                    <input type="hidden" name="cart_item_id" value="<?= $item['id'] ?>">

                                    <input
                                        type="number"
                                        name="quantity"
                                        min="1"
                                        value="<?= $item['quantity'] ?>"
                                        class="cart-item__quantity"
                                    >

                                    <button type="submit" class="cart-item__update">
                                        Изменить количество
                                    </button>
                                </form>

                                <form action="../cart/remove.php" method="POST" class="cart-item__remove-form">
                                    <input type="hidden" name="cart_item_id" value="<?= $item['id'] ?>">
                                    <button type="submit" class="cart-item__remove">
                                        Удалить
                                    </button>
                                </form>
                            </div>

                            <div class="cart-item__sum">
                                <?= number_format($item['price'] * $item['quantity'], 0, '.', ' ') ?>₽
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="cart-page__summary">
                    <p class="cart-page__total">
                        Итоговая сумма: <strong><?= number_format($totalAmount, 0, '.', ' ') ?>₽</strong>
                    </p>
                </div>
            <?php else: ?>
                <p class="cart-page__empty">Корзина пуста</p>
            <?php endif; ?>

            <div class="cart-page__actions">
                <a href="../pages/catalog.php" class="cart-page__back">Вернуться в каталог</a>
            </div>
        </div>
    </main>
</body>
</html>