<?php
$title = 'Реєстрація';
$active = 'register';
require __DIR__ . '/../layout/header.php';
?>
<section class="card auth-card">
    <h2>Реєстрація</h2>
    <?php if ($error): ?>
        <div class="flash error"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" action="<?= e(url('/register')) ?>">
        <label for="login">Логін (3–50 символів)</label>
        <input type="text" id="login" name="login" value="<?= e($_POST['login'] ?? '') ?>" required>
        <label for="password">Пароль (від 6 символів)</label>
        <input type="password" id="password" name="password" required>
        <button type="submit">Зареєструватися</button>
    </form>
    <p class="notice" style="margin-top:14px">Уже є обліковий запис? <a href="<?= e(url('/login')) ?>">Увійти</a></p>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
