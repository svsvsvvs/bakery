<?php
session_start();
require_once '../config/db.php';

$productId = (int)($_GET['id'] ?? 0);

if ($productId <= 0) {
    die('Товар не найден');
}

$stmt = $pdo->prepare("
    SELECT products.*, categories.name AS category_name
    FROM products
    JOIN categories ON products.category_id = categories.id
    WHERE products.id = ?
");
$stmt->execute([$productId]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die('Товар не найден');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> — Пудра</title>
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
    <?php if (isset($_SESSION['user'])): ?>
        <a href="profile.php" class="nav__link">
            <?= htmlspecialchars($_SESSION['user']['name']) ?>
        </a>
    <?php else: ?>
        <a href="../index.php" class="nav__link">ВХОД</a>
    <?php endif; ?>
</li>
<li class="nav__item">
    <a href="../cart/index.php" class="nav__link">КОРЗИНА</a>
</li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="product-page">
        <div class="container">
            <a href="../index.php" class="product-page__back-link">Вернуться на Главную</a>

            <div class="product-page__top">
                <div class="product-page__gallery">
                    <div class="product-page__main-image">
                        <img
                            src="../assets/img/<?= htmlspecialchars($product['image']) ?>"
                            alt="<?= htmlspecialchars($product['name']) ?>"
                            class="product-page__img"
                        >
                    </div>

                    <div class="product-page__thumbs">
                        <button type="button" class="product-page__thumb">
                            <img
                                src="../assets/img/<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>"
                            >
                        </button>
                        <button type="button" class="product-page__thumb">
                            <img
                                src="../assets/img/<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>"
                            >
                        </button>
                        <button type="button" class="product-page__thumb">
                            <img
                                src="../assets/img/<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>"
                            >
                        </button>
                    </div>
                </div>

                <div class="product-page__info">
                    <h1 class="product-page__title">
                        <?= htmlspecialchars($product['name']) ?>
                    </h1>

                    <p class="product-page__description">
                        <?= htmlspecialchars($product['description']) ?>
                    </p>

                    <p class="product-page__price">
                        <?= number_format($product['price'], 0, '.', ' ') ?> РУБ.
                    </p>

                    <button type="button" class="product-page__button">В корзину</button>
                </div>
            </div>

            <div class="product-page__details">
                <h2 class="product-page__details-title">ХАРАКТЕРИСТИКИ:</h2>

                <div class="product-page__details-group">
                    <h3 class="product-page__details-subtitle">ВКУС:</h3>
                    <p class="product-page__details-text"><?= htmlspecialchars($product['category_name']) ?></p>
                </div>

                <div class="product-page__details-group">
                    <h3 class="product-page__details-subtitle">СОСТАВ:</h3>
                    <p class="product-page__details-text">
                        Сливки молочные, молоко цельное сгущенное с сахаром, сахар-песок,
                        натуральные ингредиенты, мука пшеничная.
                    </p>
                </div>

                <div class="product-page__details-group">
                    <h3 class="product-page__details-subtitle">СРОК ХРАНЕНИЯ:</h3>
                    <p class="product-page__details-text">
                        До 7 суток. Хранить при температуре +5 градусов.
                    </p>
                </div>
            </div>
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