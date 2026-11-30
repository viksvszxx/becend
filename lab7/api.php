<?php
require_once __DIR__ . '/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$resource = $_GET['resource'] ?? '';
$action = $_GET['action'] ?? null;
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

function readJsonBody(): array {
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : [];
}

function respond(mixed $data, int $status = 200): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function deleteUploadedFile(?string $filename): void {
    if ($filename !== null && is_file(UPLOAD_DIR . $filename)) {
        unlink(UPLOAD_DIR . $filename);
    }
}

if ($resource === 'categories' && $method === 'GET') {
    respond(array_map(
        fn($c) => $c->toArray(),
        array_values($repository->getCategories())
    ));
}

if ($resource === 'categories' && $method === 'POST') {
    $name = trim(readJsonBody()['name'] ?? '');
    if ($name === '') {
        respond(['error' => 'Поле name обов’язкове'], 400);
    }
    if ($repository->categoryExists($name)) {
        respond(['error' => 'Категорія з такою назвою вже існує'], 409);
    }
    respond($repository->createCategory($name)->toArray(), 201);
}

if ($resource === 'categories' && $method === 'PUT') {
    $name = trim(readJsonBody()['name'] ?? '');
    if ($id === null || $repository->findCategoryById($id) === null) {
        respond(['error' => 'Категорію не знайдено'], 404);
    }
    if ($name === '' || $repository->categoryExists($name, $id)) {
        respond(['error' => 'Некоректна або повторна назва категорії'], 400);
    }
    $repository->updateCategory($id, $name);
    respond($repository->findCategoryById($id)->toArray());
}

if ($resource === 'categories' && $method === 'DELETE') {
    if ($id === null || $repository->findCategoryById($id) === null) {
        respond(['error' => 'Категорію не знайдено'], 404);
    }
    if (!$repository->deleteCategory($id)) {
        respond(['error' => 'Категорія містить команди, її не можна видалити'], 409);
    }
    respond(['deleted' => $id]);
}

if ($resource === 'commands' && $method === 'GET') {
    respond(array_map(
        fn($c) => $c->toArray(),
        array_values($repository->findAll())
    ));
}

if ($resource === 'commands' && $method === 'POST' && $action === null) {
    $data = readJsonBody();
    $name = trim($data['name'] ?? '');
    $category = $repository->findCategoryById((int) ($data['category_id'] ?? 0));
    $description = trim($data['description'] ?? '');
    $syntax = trim($data['syntax'] ?? '');

    if ($name === '' || $category === null || $description === '' || $syntax === '') {
        respond(['error' => 'Некоректні дані команди'], 400);
    }
    if ($repository->commandExists($name)) {
        respond(['error' => 'Команда з такою назвою вже існує'], 409);
    }
    $command = $repository->create($name, $category, $description, $syntax);
    respond($command->toArray(), 201);
}

if ($resource === 'commands' && $method === 'PUT') {
    $data = readJsonBody();
    $command = $id === null ? null : $repository->findById($id);
    if ($command === null) {
        respond(['error' => 'Команду не знайдено'], 404);
    }
    $name = trim($data['name'] ?? '');
    $category = $repository->findCategoryById((int) ($data['category_id'] ?? 0));
    $description = trim($data['description'] ?? '');
    $syntax = trim($data['syntax'] ?? '');

    if ($name === '' || $category === null || $description === '' || $syntax === '') {
        respond(['error' => 'Некоректні дані команди'], 400);
    }
    if ($repository->commandExists($name, $id)) {
        respond(['error' => 'Команда з такою назвою вже існує'], 409);
    }
    $repository->updateCommand(
        $id, $name, $category, $description, $syntax, $command->getScreenshot()
    );
    respond($repository->findById($id)->toArray());
}

if ($resource === 'commands' && $method === 'DELETE') {
    $command = $id === null ? null : $repository->findById($id);
    if ($command === null) {
        respond(['error' => 'Команду не знайдено'], 404);
    }
    deleteUploadedFile($command->getScreenshot());
    $repository->deleteCommand($id);
    respond(['deleted' => $id]);
}

if ($resource === 'commands' && $action === 'screenshot' && $method === 'POST') {
    $command = $id === null ? null : $repository->findById($id);
    if ($command === null) {
        respond(['error' => 'Команду не знайдено'], 404);
    }
    if (empty($_FILES['screenshot']['name'])
        || $_FILES['screenshot']['error'] !== UPLOAD_ERR_OK) {
        respond(['error' => 'Файл не надіслано або сталася помилка завантаження'], 400);
    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $mimeType = mime_content_type($_FILES['screenshot']['tmp_name']);
    if (!isset($allowedTypes[$mimeType])) {
        respond(['error' => 'Дозволені лише зображення JPEG, PNG чи WEBP'], 400);
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    $filename = uniqid('command_', true) . '.' . $allowedTypes[$mimeType];
    if (!move_uploaded_file($_FILES['screenshot']['tmp_name'], UPLOAD_DIR . $filename)) {
        respond(['error' => 'Не вдалося зберегти файл на сервері'], 500);
    }

    deleteUploadedFile($command->getScreenshot());
    $repository->attachScreenshot($id, $filename);
    respond($repository->findById($id)->toArray());
}

if ($resource === 'examples' && $method === 'POST') {
    $data = readJsonBody();
    $commandId = (int) ($data['command_id'] ?? 0);
    $description = trim($data['description'] ?? '');
    $code = trim($data['code'] ?? '');

    if ($description === '' || $code === '' || $repository->findById($commandId) === null) {
        respond(['error' => 'Некоректні дані прикладу'], 400);
    }
    $repository->addExample($commandId, $description, $code);
    respond($repository->findById($commandId)->toArray(), 201);
}

if ($resource === 'examples' && $method === 'PUT') {
    $data = readJsonBody();
    $description = trim($data['description'] ?? '');
    $code = trim($data['code'] ?? '');

    if ($id === null || $repository->findExampleById($id) === null) {
        respond(['error' => 'Приклад не знайдено'], 404);
    }
    if ($description === '' || $code === '') {
        respond(['error' => 'Некоректні дані прикладу'], 400);
    }
    $repository->updateExample($id, $description, $code);
    respond(['updated' => $id]);
}

if ($resource === 'examples' && $method === 'DELETE') {
    if ($id === null || !$repository->deleteExample($id)) {
        respond(['error' => 'Приклад не знайдено'], 404);
    }
    respond(['deleted' => $id]);
}

respond(['error' => 'Невідомий маршрут'], 404);
