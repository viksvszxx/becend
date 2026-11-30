<?php
require_once __DIR__ . '/bootstrap.php';

requirePost();

$action = $_POST['action'] ?? '';
$id = (int) ($_POST['id'] ?? 0);

if ($action === 'delete') {
    $command = $repository->findById($id);
    if ($command === null) {
        redirectWithMessage('error', 'Команду не знайдено.');
    }
    $title = $command->getName();
    deleteUploadedFile($command->getScreenshot());
    $repository->deleteCommand($id);
    redirectWithMessage('success', 'Команду «' . $title . '» видалено.');
}

$name = trim($_POST['name'] ?? '');
$category = $repository->findCategoryById((int) ($_POST['category_id'] ?? 0));
$description = trim($_POST['description'] ?? '');
$syntax = trim($_POST['syntax'] ?? '');
$query = $action === 'update' ? 'edit=command&id=' . $id : '';

if ($name === '' || $category === null || $description === '' || $syntax === '') {
    redirectWithMessage('error', 'Заповніть усі поля коректно.', 'command', $query);
}

if ($action === 'add') {
    if ($repository->commandExists($name)) {
        redirectWithMessage('error', 'Команда з такою назвою вже існує.', 'command');
    }
    $screenshot = uploadImage('screenshot', 'command');
    $repository->create($name, $category, $description, $syntax, $screenshot);
    redirectWithMessage('success', 'Команду «' . $name . '» додано.');
}

if ($action === 'update') {
    $command = $repository->findById($id);
    if ($command === null) {
        redirectWithMessage('error', 'Команду не знайдено.');
    }
    if ($repository->commandExists($name, $id)) {
        redirectWithMessage(
            'error', 'Команда з такою назвою вже існує.', 'command', $query
        );
    }
    $screenshot = $command->getScreenshot();
    $newScreenshot = uploadImage('screenshot', 'command', $query);
    if ($newScreenshot !== null) {
        deleteUploadedFile($screenshot);
        $screenshot = $newScreenshot;
    }
    $repository->updateCommand($id, $name, $category, $description, $syntax, $screenshot);
    redirectWithMessage('success', 'Команду «' . $name . '» оновлено.');
}

redirectWithMessage('error', 'Невідома дія.');
