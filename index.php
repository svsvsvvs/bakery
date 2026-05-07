<?php
session_start();
?>
<?php if (isset($_GET['register_error']) && $_GET['register_error'] === 'empty'): ?>
    <p>Заполните все поля регистрации</p>
<?php endif; ?>

<?php if (isset($_GET['register_error']) && $_GET['register_error'] === 'exists'): ?>
    <p>Пользователь с таким номером уже существует</p>
<?php endif; ?>

<?php if (isset($_GET['register_success'])): ?>
    <p>Регистрация прошла успешно</p>
<?php endif; ?>

<?php if (isset($_GET['login_error']) && $_GET['login_error'] === 'empty'): ?>
    <p>Заполните все поля входа</p>
<?php endif; ?>

<?php if (isset($_GET['login_error']) && $_GET['login_error'] === 'notfound'): ?>
    <p>Пользователь не найден</p>
<?php endif; ?>

<?php if (isset($_GET['login_error']) && $_GET['login_error'] === 'wrong'): ?>
    <p>Неверный пароль</p>
<?php endif; ?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Пудра</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="page">
        <header class="header">
            <div class="container header__container">
                <div class="header__logo logo">
                    <a href="#" class="logo__link">
                        <span class="logo__title">ПУДРА</span>
                        <span class="logo__subtitle">КОНДИТЕРСКАЯ, В КОТОРУЮ ВЕРНЁШЬСЯ<br>ТОЧНО.</span>
                    </a>
                </div>

                <nav class="header__nav nav">
                    <ul class="nav__list">
                        
                        <li class="nav__item">
                            <a href="#about" class="nav__link">О НАС</a>
                        </li>
                        <li class="nav__item">
    <?php if (isset($_SESSION['user'])): ?>
        <span class="nav__link"><?= htmlspecialchars($_SESSION['user']['name']) ?></span>
    <?php else: ?>
        <button type="button" class="nav__link nav__link--button" id="open-auth-modal">ВХОД</button>
    <?php endif; ?>
</li>
<li class="nav__item">
    <?php if (isset($_SESSION['user'])): ?>
        <a href="auth/logout.php" class="nav__link">ВЫЙТИ</a>
    <?php endif; ?>
    <li class="nav__item">
    <a href="cart/index.php" class="nav__link">КОРЗИНА</a>
</li>
</li>
</li>
                    </ul>
                </nav>
            </div>
        </header>

        <main class="main">
            <section class="hero">
                <div class="container hero__container">
                    <div class="hero__image">
                        <img src="assets\img\banner_keks.png" alt="Кекс с инжиром" class="hero__img">
                    </div>

                    <div class="hero__content">
                        <h1 class="hero__title">
                            СЛАДКАЯ<br>
                            НОВИНКА УЖЕ<br>
                            В ПУДРЕ
                        </h1>

                        <p class="hero__text">
                            <span class="hero__text-accent">КАРАМЕЛЬНЫЕ</span>
                            КЕКСЫ С<br>
                            ЦЕЛЬНЫМ ИНЖИРОМ
                        </p>
                    </div>
                </div>
            </section>

            <section class="advantages" id="about">
                <div class="container">
                    <h2 class="section-title advantages__title">ПОЧЕМУ МЫ?</h2>

                    <div class="advantages__list">
                        <article class="advantages__item advantage-card">
                            <div class="advantage-card__icon">
                                <img src="assets/img/Vector1.svg" alt="Экологичность">
                            </div>
                            <h3 class="advantage-card__title">ЭКОЛОГИЧЕСКИ ЧИСТЫЕ ИНГРЕДИЕНТЫ</h3>
                            <p class="advantage-card__text">
                                Для производства продукции используются только свежие и
                                экологически чистые продукты, преимущественно российских производителей.
                            </p>
                        </article>

                        <article class="advantages__item advantage-card">
                            <div class="advantage-card__icon">
                                <img src="assets/img/Vector2.svg" alt="Высокое качество">
                            </div>
                            <h3 class="advantage-card__title">ВЫСОКОЕ КАЧЕСТВО</h3>
                            <p class="advantage-card__text">
                                Качество, проверенное временем и подтвержденное выбором
                                наших постоянных клиентов.
                            </p>
                        </article>

                        <article class="advantages__item advantage-card">
                            <div class="advantage-card__icon">
                                <img src="assets/img/Vector3.svg" alt="Широкий выбор">
                            </div>
                            <h3 class="advantage-card__title">ШИРОКИЙ ВЫБОР</h3>
                            <p class="advantage-card__text">
                                В кондитерских «Пудра» представлен богатый ассортимент
                                продукции, который сможет удовлетворить вкусовые пристрастия любого гурмана.
                            </p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="catalog-preview">
                <div class="container">
                    <h2 class="section-title catalog-preview__title">АССОРТИМЕНТ</h2>

                    <div class="catalog-preview__grid">
                        <article class="product-card">
                           <img src="assets/img/cupcake-walnut.png" alt="Кекс со сливочной начинкой и грецким орехом" class="product-card__image">
                            <h3 class="product-card__title">Кекс со сливочной начинкой и грецким орехом</h3>
                            <div class="product-card__footer">
                                <span class="product-card__price">190₽</span>
                                <form action="cart/add.php" method="POST" class="product-card__cart-form">
    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
    <button type="submit" class="product-card__button">В корзину</button>
</form>
                            </div>
                        </article>

                        <article class="product-card">
                            <img src="assets/img/trifle-caramel-berries.png" alt="Трайфл с карамелью и ягодами" class="product-card__image">
                            <h3 class="product-card__title">Трайфл с карамелью и ягодами</h3>
                            <div class="product-card__footer">
                                <span class="product-card__price">230₽</span>
                                <form action="cart/add.php" method="POST" class="product-card__cart-form">
    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
    <button type="submit" class="product-card__button">В корзину</button>
</form>
                            </div>
                        </article>

                        <article class="product-card">
                            <img src="assets/img/muffin-chocolate-almond.png" alt="Маффин с молочным шоколадом и миндалем" class="product-card__image">
                            <h3 class="product-card__title">Маффин с молочным шоколадом и миндалем</h3>
                            <div class="product-card__footer">
                                <span class="product-card__price">130₽</span>
                                <form action="cart/add.php" method="POST" class="product-card__cart-form">
    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
    <button type="submit" class="product-card__button">В корзину</button>
</form>
                            </div>
                        </article>

                        <article class="product-card">
                            <img src="assets/img/muffin-birch-coffee.png" alt="Маффин с берёзовым соком и кофейным зерном" class="product-card__image">
                            <h3 class="product-card__title">Маффин с берёзовым соком и кофейным зерном</h3>
                            <div class="product-card__footer">
                                <span class="product-card__price">130₽</span>
                                <form action="cart/add.php" method="POST" class="product-card__cart-form">
    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
    <button type="submit" class="product-card__button">В корзину</button>
</form>
                            </div>
                        </article>

                        <article class="product-card">
                            <img src="assets/img/muffin-pistachio.png" alt="Маффин с фисташковой начинкой и листиком" class="product-card__image">
                            <h3 class="product-card__title">Маффин с фисташковой начинкой и листиком</h3>
                            <div class="product-card__footer">
                                <span class="product-card__price">130₽</span>
                                <form action="cart/add.php" method="POST" class="product-card__cart-form">
    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
    <button type="submit" class="product-card__button">В корзину</button>
</form>
                            </div>
                        </article>

                        <article class="product-card">
                            <img src="assets/img/muffin-raspberry-chocolate.png" alt="Маффин с малиновой начинкой и шоколадом" class="product-card__image">
                            <h3 class="product-card__title">Маффин с малиновой начинкой и шоколадом</h3>
                            <div class="product-card__footer">
                                <span class="product-card__price">130₽</span>
                                <form action="cart/add.php" method="POST" class="product-card__cart-form">
    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
    <button type="submit" class="product-card__button">В корзину</button>
</form>
                            </div>
                        </article>
                    </div>

                    <div class="catalog-preview__more">
                        <a href="pages/catalog.php" class="catalog-preview__more-button">Посмотреть все</a>
                    </div>
                </div>
            </section>
        </main>

        <footer class="footer">
            <div class="container footer__container">
                <div class="footer__logo logo">
                    <a href="#" class="logo__link">
                        <span class="logo__title">ПУДРА</span>
                        <span class="logo__subtitle">КОНДИТЕРСКАЯ, В КОТОРУЮ ВЕРНЁШЬСЯ<br>ТОЧНО.</span>
                    </a>
                </div>

                <p class="footer__copyright">Все права защищены</p>

                <div class="footer__socials socials">
                    <p class="socials__title">МЫ В СОЦИАЛЬНЫХ СЕТЯХ</p>
                    <div class="socials__list">
                        <a href="#" class="socials__link"> <img src="assets/img/whatsapp.svg" alt="whatsapp"></a>
                        <a href="#" class="socials__link"><img src="assets/img/instagram.svg" alt="instgram"></a>
                        <a href="#" class="socials__link"><img src="assets/img/facebook.svg" alt="facebook"></a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <div class="modal" id="auth-modal">
    <div class="modal__overlay"></div>

    <div class="modal__content">
        <button class="modal__close" type="button" id="close-auth-modal">×</button>

        <div class="modal__tabs">
    <button class="modal__tab modal__tab--active" type="button" data-tab="login">Вход</button>
    <button class="modal__tab" type="button" data-tab="register">Регистрация</button>
</div>

<div class="modal__body">
    <div class="modal__panel modal__panel--active" data-panel="login">
        <form action="auth/login.php" method="POST" class="auth-form">
            <input type="text" name="phone" placeholder="Номер телефона" class="auth-form__input">
            <input type="password" name="password" placeholder="Пароль" class="auth-form__input">
            <button type="submit" class="auth-form__button">ВОЙТИ</button>
        </form>
    </div>

    <div class="modal__panel" data-panel="register">
        <form action="auth/register.php" method="POST" class="auth-form">
            <input type="text" name="name" placeholder="Имя" class="auth-form__input">
            <input type="text" name="phone" placeholder="Номер телефона" class="auth-form__input">
            <input type="password" name="password" placeholder="Пароль" class="auth-form__input">
            <button type="submit" class="auth-form__button">ЗАРЕГИСТРИРОВАТЬСЯ</button>
        </form>
    </div>
</div>
    </div>
</div>
<script src="assets/js/modal.js"></script>
</body>
</html>