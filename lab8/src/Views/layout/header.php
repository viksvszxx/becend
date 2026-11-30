<?php use App\Auth; ?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Довідник') ?> — Довідник команд Windows</title>
    <link rel="stylesheet" href="<?= e(url('/assets/style.css')) ?>">
</head>
<body>
<header class="hero">
    <div class="container">
        <h1>Довідник консольних команд ОС Windows</h1>
        <nav class="nav">
            <a href="<?= e(url('/commands')) ?>"<?= ($active ?? '') === 'commands' ? ' class="active"' : '' ?>>Команди</a>
            <a href="<?= e(url('/categories')) ?>"<?= ($active ?? '') === 'categories' ? ' class="active"' : '' ?>>Категорії</a>
            <a href="<?= e(url('/examples')) ?>"<?= ($active ?? '') === 'examples' ? ' class="active"' : '' ?>>Приклади</a>
            <span class="spacer"></span>
            <?php if (Auth::check()): ?>
                <span class="user">Користувач: <?= e(Auth::login()) ?></span>
                <form method="post" action="<?= e(url('/logout')) ?>">
                    <button type="submit" class="link">Вийти</button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('/login')) ?>"<?= ($active ?? '') === 'login' ? ' class="active"' : '' ?>>Вхід</a>
                <a href="<?= e(url('/register')) ?>"<?= ($active ?? '') === 'register' ? ' class="active"' : '' ?>>Реєстрація</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<div class="container content">
<?php if ($flash = takeFlash()): ?>
    <div class="flash <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>
