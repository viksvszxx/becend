<?php
$title = 'Вхід';
$active = 'login';
require __DIR__ . '/../layout/header.php';
?>
<section class="card auth-card">
    <h2>Вхід</h2>
    <?php if ($error): ?>
        <div class="flash error"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" action="<?= e(url('/login')) ?>">
        <label for="login">Логін</label>
        <input type="text" id="login" name="login" value="<?= e($_POST['login'] ?? '') ?>" required>
        <label for="password">Пароль</label>
        <input type="password" id="password" name="password" required>
        <button type="submit">Увійти</button>
    </form>
    <p class="notice" style="margin-top:14px">Немає облікового запису? <a href="<?= e(url('/register')) ?>">Зареєструватися</a></p>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
