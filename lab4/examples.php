<?php
require_once __DIR__ . '/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT;

$items = [];
foreach ($repository->findAll() as $command) {
    foreach ($command->getExamples() as $example) {
        $items[$example->getId()] = [
            'id'          => $example->getId(),
            'command_id'  => $command->getId(),
            'command'     => $command->getName(),
            'description' => $example->getDescription(),
            'code'        => $example->getCode(),
        ];
    }
}

$id = $_GET['id'] ?? null;

if ($id !== null) {
    if (!isset($items[(int) $id])) {
        http_response_code(404);
        echo json_encode(['error' => 'Приклад не знайдено'], $flags);
        exit;
    }
    echo json_encode($items[(int) $id], $flags);
    exit;
}

echo json_encode(array_values($items), $flags);
