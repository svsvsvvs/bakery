<?php
require_once __DIR__ . '/../includes/auth_functions.php';

echo "<h2>Тест функции проверки пароля</h2>";

$plainPassword = '123456';
$hash = password_hash($plainPassword, PASSWORD_DEFAULT);

$result1 = checkPassword('123456', $hash);
$result2 = checkPassword('wrongpass', $hash);

echo "Тест 1: правильный пароль -> ";
echo $result1 ? "ПРОЙДЕН<br>" : "НЕ ПРОЙДЕН<br>";

echo "Тест 2: неправильный пароль -> ";
echo !$result2 ? "ПРОЙДЕН<br>" : "НЕ ПРОЙДЕН<br>";