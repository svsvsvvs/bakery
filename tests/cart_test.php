<?php
require_once __DIR__ . '/../includes/cart_functions.php';

echo "<h2>Тест функций корзины</h2>";

$cart = [];

/* Добавление нового товара */
$cart = addToCart($cart, 1);
echo "Тест 1: добавление нового товара -> ";
echo (isset($cart[1]) && $cart[1]['quantity'] === 1) ? "ПРОЙДЕН<br>" : "НЕ ПРОЙДЕН<br>";

/* Повторное добавление того же товара */
$cart = addToCart($cart, 1);
echo "Тест 2: повторное добавление увеличивает количество -> ";
echo ($cart[1]['quantity'] === 2) ? "ПРОЙДЕН<br>" : "НЕ ПРОЙДЕН<br>";

/* Добавление второго товара */
$cart = addToCart($cart, 2);
echo "Тест 3: добавление второго товара -> ";
echo (isset($cart[2]) && count($cart) === 2) ? "ПРОЙДЕН<br>" : "НЕ ПРОЙДЕН<br>";

/* Удаление товара */
$cart = removeFromCart($cart, 1);
echo "Тест 4: удаление товара -> ";
echo (!isset($cart[1]) && isset($cart[2])) ? "ПРОЙДЕН<br>" : "НЕ ПРОЙДЕН<br>";

/* Удаление несуществующего товара */
$cart = removeFromCart($cart, 999);
echo "Тест 5: удаление несуществующего товара -> ";
echo (count($cart) === 1 && isset($cart[2])) ? "ПРОЙДЕН<br>" : "НЕ ПРОЙДЕН<br>";