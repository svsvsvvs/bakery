<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user'])) {
    header('Location: ../index.php?login_required=1');
    exit;
}

$userId = $_SESSION['user']['id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die('Пользователь не найден');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '' || $phone === '') {
        $error = 'Имя и телефон обязательны для заполнения';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE phone = ? AND id != ?");
        $stmt->execute([$phone, $userId]);

        if ($stmt->fetch()) {
            $error = 'Пользователь с таким номером уже существует';
        } else {
            $stmt = $pdo->prepare("
                UPDATE users
                SET name = ?, phone = ?, email = ?
                WHERE id = ?
            ");
            $stmt->execute([$name, $phone, $email, $userId]);

            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['phone'] = $phone;

            $success = 'Данные успешно обновлены';

            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактирование профиля — Пудра</title>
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
                        <a href="profile.php" class="nav__link"><?= htmlspecialchars($user['name']) ?></a>
                    </li>
                    <li class="nav__item">
                        <a href="../cart/index.php" class="nav__link">КОРЗИНА</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="edit-profile-page">
        <div class="container">
            <section class="edit-profile-card">
                <h1 class="edit-profile-card__title">РЕДАКТИРОВАНИЕ ПРОФИЛЯ</h1>

                <?php if ($error): ?>
                    <p class="edit-profile-card__message edit-profile-card__message--error">
                        <?= htmlspecialchars($error) ?>
                    </p>
                <?php endif; ?>

                <?php if ($success): ?>
                    <p class="edit-profile-card__message edit-profile-card__message--success">
                        <?= htmlspecialchars($success) ?>
                    </p>
                <?php endif; ?>

                <form method="POST" class="edit-profile-form">
                    <input
                        type="text"
                        name="name"
                        value="<?= htmlspecialchars($user['name'] ?? '') ?>"
                        placeholder="Имя"
                        class="edit-profile-form__input"
                    >

                    <input
                        type="text"
                        name="phone"
                        value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                        placeholder="Номер телефона"
                        class="edit-profile-form__input"
                    >

                    <input
                        type="email"
                        name="email"
                        value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                        placeholder="Email"
                        class="edit-profile-form__input"
                    >

                    <div class="edit-profile-form__actions">
                        <button type="submit" class="edit-profile-form__button">
                            Сохранить
                        </button>
                        <a href="profile.php" class="edit-profile-form__back">
                            Назад
                        </a>
                    </div>
                </form>
            </section>
        </div>
    </main>
</div>
</body>
</html>