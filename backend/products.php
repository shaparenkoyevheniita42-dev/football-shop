<?php
function db(): PDO {
    $dir = __DIR__ . '/data';
    $pdo = new PDO('sqlite:' . $dir . '/shop.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $pdo->exec('CREATE TABLE IF NOT EXISTS products (
        id INTEGER PRIMARY KEY,
        name TEXT NOT NULL,
        category TEXT NOT NULL,
        price INTEGER NOT NULL,
        image TEXT NOT NULL
    )');

    $count = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    if ($count === 0) {
        $items = json_decode(file_get_contents($dir . '/products.json'), true);
        $stmt = $pdo->prepare('INSERT INTO products (id, name, category, price, image)
                               VALUES (?, ?, ?, ?, ?)');
        foreach ($items as $p) {
            $stmt->execute([$p['id'], $p['name'], $p['category'], $p['price'], $p['image']]);
        }
    }
    return $pdo;
}
