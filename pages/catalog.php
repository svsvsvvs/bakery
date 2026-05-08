<?php
session_start();
require_once '../config/db.php';

$search = trim($_GET['search'] ?? '');
$sort = $_GET['sort'] ?? '';
$category = trim($_GET['category'] ?? '');
$price_from = trim($_GET['price_from'] ?? '');
$price_to = trim($_GET['price_to'] ?? '');

$sql = "
    SELECT products.*, categories.name AS category_name
    FROM products
    JOIN categories ON products.category_id = categories.id
    WHERE 1
";

$params = [];

if ($search !== '') {
    $sql .= " AND (products.name LIKE ? OR products.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category !== '') {
    $sql .= " AND categories.name = ?";
    $params[] = $category;
}

if ($price_from !== '') {
    $sql .= " AND products.price >= ?";
    $params[] = $price_from;
}

if ($price_to !== '') {
    $sql .= " AND products.price <= ?";
    $params[] = $price_to;
}

switch ($sort) {
    case 'price_asc':
        $sql .= " ORDER BY products.price ASC";
        break;
    case 'price_desc':
        $sql .= " ORDER BY products.price DESC";
        break;
    case 'name_asc':
        $sql .= " ORDER BY products.name ASC";
        break;
    default:
        $sql .= " ORDER BY products.id ASC";
        break;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categoriesStmt = $pdo->query("SELECT name FROM categories ORDER BY name ASC");
$categories = $categoriesStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ассортимент — Пудра</title>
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

    <main class="catalog-layout">
        <div class="container">
            <h1 class="catalog-layout__title">АССОРТИМЕНТ</h1>

            <div class="catalog-layout__top">
                <form method="GET" class="catalog-filters">
                    <div class="catalog-filters__group">
                        <div class="catalog-filters__select-wrap">
                            <select name="sort" class="catalog-filters__select">
                                <option value="">ЦЕНА</option>
                                <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>По возрастанию</option>
                                <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>По убыванию</option>
                            </select>
                        </div>

                        <div class="catalog-filters__prices">
                            <input
                                type="number"
                                name="price_from"
                                placeholder="От"
                                value="<?= htmlspecialchars($price_from) ?>"
                                class="catalog-filters__input"
                            >
                            <input
                                type="number"
                                name="price_to"
                                placeholder="До"
                                value="<?= htmlspecialchars($price_to) ?>"
                                class="catalog-filters__input"
                            >
                        </div>

                        <button type="submit" class="catalog-filters__button">Применить</button>
                    </div>

                    <div class="catalog-filters__group catalog-filters__group--category">
                        <div class="catalog-filters__select-wrap">
                            <select name="category" class="catalog-filters__select">
                                <option value="">КАТЕГОРИИ</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat['name']) ?>" <?= $category === $cat['name'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <div class="catalog-page__grid">
    <?php if ($products): ?>
        <?php foreach ($products as $product): ?>
           <article class="catalog-card">
    <a href="product.php?id=<?= $product['id'] ?>" class="catalog-card__image-link">
        <img
            src="../assets/img/<?= htmlspecialchars($product['image']) ?>"
            alt="<?= htmlspecialchars($product['name']) ?>"
            class="catalog-card__image"
        >
    </a>

    <h3 class="catalog-card__title">
        <a href="product.php?id=<?= $product['id'] ?>" class="catalog-card__title-link">
            <?= htmlspecialchars($product['name']) ?>
        </a>
    </h3>

    <p class="catalog-card__description">
        <?= htmlspecialchars($product['description']) ?>
    </p>

    <div class="catalog-card__footer">
        <span class="catalog-card__price">
            <?= number_format($product['price'], 0, '.', ' ') ?>₽
        </span>

        <form action="../cart/add.php" method="POST" class="catalog-card__cart-form">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <button type="submit" class="catalog-card__button">В корзину</button>
        </form>
    </div>
</article>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="catalog-page__empty">Товары не найдены</p>
    <?php endif; ?>
</div>

            <div class="catalog-layout__pagination">
                <a href="#" class="catalog-layout__next">Далее&gt;</a>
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