<?php

function checkPassword(string $password, string $hash): bool
{
    return password_verify($password, $hash);
}