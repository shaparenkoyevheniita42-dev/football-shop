<?php
require __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

function clean(array $r): array {
    return [
        'id'       => (int)$r['id'],
        'name'     => $r['name'],
        'price'    => (int)$r['price'],
        'category' => $r['category'],
        'image'    => $r['image'],
    ];
}

try {
    $pdo = db();
    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([(int)$_GET['id']]);
        $row = $stmt->fetch();
        if (!$row) {
            http_response_code(404);
            echo json_encode(['error' => 'Not found']);
            exit;
        }
        echo json_encode(clean($row), JSON_UNESCAPED_UNICODE);
    } else {
        $rows = $pdo->query('SELECT * FROM products ORDER BY id')->fetchAll();
        echo json_encode(array_map('clean', $rows), JSON_UNESCAPED_UNICODE);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
}
