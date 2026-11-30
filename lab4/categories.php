<?php
require_once __DIR__ . '/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT;
$categories = $repository->getCategories();
$id = $_GET['id'] ?? null;

if ($id !== null) {
    if (!isset($categories[(int) $id])) {
        http_response_code(404);
        echo json_encode(['error' => 'Категорію не знайдено'], $flags);
        exit;
    }
    echo json_encode($categories[(int) $id]->toArray(), $flags);
    exit;
}

$all = array_map(
    fn(Category $c) => $c->toArray(),
    array_values($categories)
);
echo json_encode($all, $flags);
