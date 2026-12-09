<?php
// Лише підключення до бази. Структура створюється в migrate.php,
// дані додаються в seed.php.
function db(): PDO {
    $pdo = new PDO('sqlite:' . __DIR__ . '/data/shop.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $pdo;
}
