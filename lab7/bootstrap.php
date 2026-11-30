<?php
require_once __DIR__ . '/classes/Category.php';
require_once __DIR__ . '/classes/Example.php';
require_once __DIR__ . '/classes/Command.php';
require_once __DIR__ . '/classes/CommandRepository.php';

const UPLOAD_DIR = __DIR__ . '/uploads/';

$pdo = new PDO(
    'mysql:host=localhost;dbname=windows_commands;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);

$repository = new CommandRepository($pdo);
