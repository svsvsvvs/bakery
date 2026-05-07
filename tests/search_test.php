<?php
require_once __DIR__ . '/../includes/catalog_functions.php';

echo "<h2>Тест функции поиска / фильтрации</h2>";

$products = [
    [
        'name' => 'Кекс со сливочной начинкой',
        'description' => 'Нежный кекс с орехом'
    ],
    [
        'name' => 'Трайфл с карамелью',
        'description' => 'Десерт с ягодами'
    ],
    [
        'name' => 'Маффин шоколадный',
        'description' => 'Маффин с шоколадом'
    ]
];

$result1 = filterProducts($products, 'кекс');
$result2 = filterProducts($products, 'ягодами');
$result3 = filterProducts($products, 'банан');

echo "Тест 1: поиск по названию -> ";
echo count($result1) === 1 ? "ПРОЙДЕН<br>" : "НЕ ПРОЙДЕН<br>";

echo "Тест 2: поиск по описанию -> ";
echo count($result2) === 1 ? "ПРОЙДЕН<br>" : "НЕ ПРОЙДЕН<br>";

echo "Тест 3: поиск без результатов -> ";
echo count($result3) === 0 ? "ПРОЙДЕН<br>" : "НЕ ПРОЙДЕН<br>";