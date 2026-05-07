<?php

function filterProducts(array $products, string $search): array
{
    $search = mb_strtolower(trim($search));

    if ($search === '') {
        return $products;
    }

    return array_filter($products, function ($product) use ($search) {
        $name = mb_strtolower($product['name']);
        $description = mb_strtolower($product['description']);

        return str_contains($name, $search) || str_contains($description, $search);
    });
}