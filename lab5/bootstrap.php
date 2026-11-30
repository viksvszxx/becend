<?php
session_start();

require_once __DIR__ . '/classes/Category.php';
require_once __DIR__ . '/classes/Example.php';
require_once __DIR__ . '/classes/Command.php';
require_once __DIR__ . '/classes/CommandRepository.php';

const UPLOAD_DIR = __DIR__ . '/uploads/';

function e(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function redirectWithMessage(
    string $type, string $message, string $form = '', string $query = ''
): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message, 'form' => $form];
    $url = 'index.php' . ($query !== '' ? '?' . $query : '');
    header('Location: ' . $url . ($form !== '' ? '#' . $form : ''));
    exit;
}

function requirePost(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php');
        exit;
    }
}

function uploadImage(string $field, string $form, string $query = ''): ?string {
    if (empty($_FILES[$field]['name'])) {
        return null;
    }
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        redirectWithMessage('error', 'Не вдалося завантажити файл.', $form, $query);
    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $tmpName = $_FILES[$field]['tmp_name'];
    $mimeType = mime_content_type($tmpName);

    if (!isset($allowedTypes[$mimeType])) {
        redirectWithMessage(
            'error', 'Дозволені лише зображення JPEG, PNG чи WEBP.', $form, $query
        );
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    $filename = uniqid('command_', true) . '.' . $allowedTypes[$mimeType];

    if (!move_uploaded_file($tmpName, UPLOAD_DIR . $filename)) {
        redirectWithMessage(
            'error', 'Не вдалося зберегти файл на сервері.', $form, $query
        );
    }
    return $filename;
}

function deleteUploadedFile(?string $filename): void {
    if ($filename !== null && is_file(UPLOAD_DIR . $filename)) {
        unlink(UPLOAD_DIR . $filename);
    }
}

$repository = new CommandRepository(
    __DIR__ . '/data/categories.csv',
    __DIR__ . '/data/commands.csv',
    __DIR__ . '/data/examples.csv'
);
