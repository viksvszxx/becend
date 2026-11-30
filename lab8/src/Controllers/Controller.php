<?php
namespace App\Controllers;

abstract class Controller
{
    protected function render(string $view, array $params = []): void
    {
        extract($params);
        require __DIR__ . '/../Views/' . $view . '.php';
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function fail(string $message, string $path): never
    {
        flash('error', $message);
        $this->redirect($path);
    }

    protected function uploadImage(string $field): ?string
    {
        if (empty($_FILES[$field]['name'])) {
            return null;
        }
        if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('Не вдалося завантажити файл.');
        }

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $tmpName = $_FILES[$field]['tmp_name'];
        $mimeType = mime_content_type($tmpName);
        if (!isset($allowedTypes[$mimeType])) {
            throw new \RuntimeException('Дозволені лише зображення JPEG, PNG чи WEBP.');
        }

        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0755, true);
        }
        $filename = uniqid('command_', true) . '.' . $allowedTypes[$mimeType];
        if (!move_uploaded_file($tmpName, UPLOAD_DIR . $filename)) {
            throw new \RuntimeException('Не вдалося зберегти файл на сервері.');
        }
        return $filename;
    }

    protected function deleteUploadedFile(?string $filename): void
    {
        if ($filename !== null && is_file(UPLOAD_DIR . $filename)) {
            unlink(UPLOAD_DIR . $filename);
        }
    }
}
