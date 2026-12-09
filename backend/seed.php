<?php
// Запуск: php backend/seed.php
require __DIR__ . '/db.php';

$pdo = db();

$count = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
if ($count > 0) {
    echo "Table products is not empty, skip\n";
    exit;
}

$items = json_decode(file_get_contents(__DIR__ . '/data/products.json'), true);
$stmt = $pdo->prepare('INSERT INTO products (id, name, category, price, image)
                       VALUES (?, ?, ?, ?, ?)');

$pdo->beginTransaction();
foreach ($items as $p) {
    $stmt->execute([$p['id'], $p['name'], $p['category'], $p['price'], $p['image']]);
}
$pdo->commit();

echo "Inserted " . count($items) . " products\n";
