<?php
require_once __DIR__ . '/bootstrap.php';

requirePost();

$action = $_POST['action'] ?? '';
$id = (int) ($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$editQuery = 'edit=category&id=' . $id;

if ($action === 'add') {
    if ($name === '') {
        redirectWithMessage('error', 'Назва категорії обов’язкова.', 'category');
    }
    if ($repository->categoryExists($name)) {
        redirectWithMessage('error', 'Категорія з такою назвою вже існує.', 'category');
    }
    $repository->createCategory($name);
    redirectWithMessage('success', 'Категорію «' . $name . '» додано.');
}

$category = $repository->findCategoryById($id);
if ($category === null) {
    redirectWithMessage('error', 'Категорію не знайдено.');
}

if ($action === 'update') {
    if ($name === '') {
        redirectWithMessage(
            'error', 'Назва категорії обов’язкова.', 'category', $editQuery
        );
    }
    if ($repository->categoryExists($name, $id)) {
        redirectWithMessage(
            'error', 'Категорія з такою назвою вже існує.', 'category', $editQuery
        );
    }
    $repository->updateCategory($id, $name);
    redirectWithMessage('success', 'Категорію оновлено.');
}

if ($action === 'delete') {
    $title = $category->getName();
    if (!$repository->deleteCategory($id)) {
        redirectWithMessage(
            'error', 'Не можна видалити категорію «' . $title . '»: у ній є команди.'
        );
    }
    redirectWithMessage('success', 'Категорію «' . $title . '» видалено.');
}

redirectWithMessage('error', 'Невідома дія.');
