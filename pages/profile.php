<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user'])) {
    header('Location: ../index.php?login_required=1');
    exit;
}

$userId = $_SESSION['user']['id'];

/* Получаем пользователя */
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die('Пользователь не найден');
}

/* Актуальные заказы */
$stmt = $pdo->prepare("
    SELECT * FROM orders
    WHERE user_id = ? AND status IN ('new', 'processing')
    ORDER BY created_at DESC
");
$stmt->execute([$userId]);
$activeOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* История заказов */
$stmt = $pdo->prepare("
    SELECT * FROM orders
    WHERE user_id = ? AND status NOT IN ('new', 'processing')
    ORDER BY created_at DESC
");
$stmt->execute([$userId]);
$orderHistory = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Для блока истории можно временно показать товары, если заказов пока нет */
$stmt = $pdo->query("SELECT * FROM products ORDER BY id ASC LIMIT 4");
$historyProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет — Пудра</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="page">
    <header class="header">
        <div class="container header__container">
            <div class="header__logo logo">
                <a href="../index.php" class="logo__link">
                    <span class="logo__title">ПУДРА</span>
                    <span class="logo__subtitle">КОНДИТЕРСКАЯ, В КОТОРУЮ ВЕРНЁШЬСЯ<br>ТОЧНО.</span>
                </a>
            </div>

            <nav class="header__nav nav">
                <ul class="nav__list">
                    <li class="nav__item">
                        <a href="../index.php#about" class="nav__link">О НАС</a>
                    </li>
                    <li class="nav__item">
                        <a href="profile.php" class="nav__link">
                            <?= htmlspecialchars($user['name']) ?>
                        </a>
                    </li>
                    <li class="nav__item">
                        <a href="../cart/index.php" class="nav__link">КОРЗИНА</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="profile-page">
        <div class="container">
            <section class="profile-card">
                <h1 class="profile-card__title">ВАШ ПРОФИЛЬ</h1>

                <div class="profile-card__content">
                    <div class="profile-card__left">
                        <div class="profile-card__avatar-wrap">
                            <img src="../assets/img/Ellipse 1.png" alt="Аватар" class="profile-card__avatar">
                        </div>
                        <p class="profile-card__name"><?= htmlspecialchars($user['name']) ?></p>
                    </div>

                    <div class="profile-card__right">
                        <div class="profile-card__field">
                            <?= htmlspecialchars($user['phone'] ?? '') ?>
                        </div>

                        <div class="profile-card__field">
                            <?= htmlspecialchars($user['email'] ?? 'Email не указан') ?>
                        </div>

                        <div class="profile-card__actions">
                            <a href="edit-profile.php" class="profile-card__edit">Изменить</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="profile-section">
                <h2 class="profile-section__title">АКТУАЛЬНЫЕ ЗАКАЗЫ</h2>

                <?php if ($activeOrders): ?>
                    <div class="profile-orders">
                        <?php foreach ($activeOrders as $order): ?>
                            <article class="profile-order">
                                <p class="profile-order__text">Заказ №<?= $order['id'] ?></p>
                                <p class="profile-order__text">Статус: <?= htmlspecialchars($order['status']) ?></p>
                                <p class="profile-order__text">Сумма: <?= number_format($order['total_amount'], 0, '.', ' ') ?>₽</p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="profile-section__empty">Пусто...</p>
                <?php endif; ?>
            </section>

            <section class="profile-section">
                <h2 class="profile-section__title">ИСТОРИЯ ЗАКАЗОВ</h2>

                <?php if ($orderHistory): ?>
                    <div class="profile-history">
                        <?php foreach ($orderHistory as $order): ?>
                            <article class="profile-order">
                                <p class="profile-order__text">Заказ №<?= $order['id'] ?></p>
                                <p class="profile-order__text">Статус: <?= htmlspecialchars($order['status']) ?></p>
                                <p class="profile-order__text">Сумма: <?= number_format($order['total_amount'], 0, '.', ' ') ?>₽</p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="profile-history-cards">
                        <?php foreach ($historyProducts as $product): ?>
                            <article class="profile-history-card">
                                <img
                                    src="../assets/img/<?= htmlspecialchars($product['image']) ?>"
                                    alt="<?= htmlspecialchars($product['name']) ?>"
                                    class="profile-history-card__image"
                                >
                                <h3 class="profile-history-card__title">
                                    <?= htmlspecialchars($product['name']) ?>
                                </h3>
                                <div class="profile-history-card__bottom">
                                    <span class="profile-history-card__price">
                                        <?= number_format($product['price'], 0, '.', ' ') ?>₽
                                    </span>
                                    <button type="button" class="profile-history-card__button">В корзину</button>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <footer class="footer">
        <div class="container footer__container">
            <div class="footer__logo logo">
                <a href="../index.php" class="logo__link">
                    <span class="logo__title">ПУДРА</span>
                    <span class="logo__subtitle">КОНДИТЕРСКАЯ, В КОТОРУЮ ВЕРНЁШЬСЯ<br>ТОЧНО.</span>
                </a>
            </div>

            <p class="footer__copyright">Все права защищены</p>

            <div class="footer__socials socials">
                <p class="socials__title">МЫ В СОЦИАЛЬНЫХ СЕТЯХ</p>
                <div class="socials__list">
                     <a href="#" class="socials__link"> <img src="../assets/img/whatsapp.svg" alt="whatsapp"></a>
                    <a href="#" class="socials__link"><img src="../assets/img/instagram.svg" alt="instgram"></a>
                    <a href="#" class="socials__link"><img src="../assets/img/facebook.svg" alt="facebook"></a>
                </div>
            </div>
        </div>
    </footer>
</div>
</body>
</html>