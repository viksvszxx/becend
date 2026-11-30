<?php
require_once __DIR__ . '/bootstrap.php';

requirePost();

$action = $_POST['action'] ?? '';
$id = (int) ($_POST['id'] ?? 0);
$description = trim($_POST['description'] ?? '');
$code = trim($_POST['code'] ?? '');

if ($action === 'add') {
    $commandId = (int) ($_POST['command_id'] ?? 0);
    if ($repository->findById($commandId) === null
        || $description === '' || $code === '') {
        redirectWithMessage('error', 'Заповніть усі поля коректно.', 'example');
    }
    $repository->addExample($commandId, $description, $code);
    redirectWithMessage('success', 'Приклад застосування додано.');
}

if ($repository->findExampleById($id) === null) {
    redirectWithMessage('error', 'Приклад не знайдено.');
}

if ($action === 'update') {
    if ($description === '' || $code === '') {
        redirectWithMessage(
            'error', 'Заповніть усі поля коректно.', 'example',
            'edit=example&id=' . $id
        );
    }
    $repository->updateExample($id, $description, $code);
    redirectWithMessage('success', 'Приклад оновлено.');
}

if ($action === 'delete') {
    $repository->deleteExample($id);
    redirectWithMessage('success', 'Приклад видалено.');
}

redirectWithMessage('error', 'Невідома дія.');
