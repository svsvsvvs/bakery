<?php

function addToCart(array $cart, int $productId): array
{
    if (isset($cart[$productId])) {
        $cart[$productId]['quantity']++;
    } else {
        $cart[$productId] = [
            'product_id' => $productId,
            'quantity' => 1
        ];
    }

    return $cart;
}

function removeFromCart(array $cart, int $productId): array
{
    if (isset($cart[$productId])) {
        unset($cart[$productId]);
    }

    return $cart;
}