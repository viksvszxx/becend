<?php
$title = 'Команди';
$active = 'commands';
require __DIR__ . '/../layout/header.php';
?>
<section class="card">
    <h2>Пошук команд</h2>
    <form method="get" action="<?= e(url('/commands')) ?>" class="search">
        <input type="text" name="q" value="<?= e($query) ?>" placeholder="Пошук за назвою, призначенням чи синтаксисом...">
        <button type="submit">Знайти</button>
        <?php if ($query !== ''): ?>
            <a class="btn btn-light" href="<?= e(url('/commands')) ?>">Скинути</a>
        <?php endif; ?>
    </form>
    <?php if ($query !== ''): ?>
        <p class="result-info">Результати за запитом «<?= e($query) ?>»: знайдено <?= count($commands) ?>.</p>
    <?php endif; ?>
</section>

<?php if ($isLoggedIn): ?>
    <?php require __DIR__ . '/form.php'; ?>
<?php else: ?>
<section class="card">
    <p class="notice">Щоб додавати, редагувати та видаляти команди, <a href="<?= e(url('/login')) ?>">увійдіть</a> або <a href="<?= e(url('/register')) ?>">зареєструйтеся</a>.</p>
</section>
<?php endif; ?>

<section class="card">
    <h2>Команди</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Назва</th><th>Категорія</th><th>Призначення</th>
                <th>Синтаксис</th><th>Скріншот</th><?php if ($isLoggedIn): ?><th>Дії</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($commands as $command): ?>
            <tr>
                <td><?= $command->getId() ?></td>
                <td><?= e($command->getName()) ?></td>
                <td><?= e($command->getCategory()->getName()) ?></td>
                <td><?= e($command->getDescription()) ?></td>
                <td><code><?= e($command->getSyntax()) ?></code></td>
                <td>
                    <?php if ($command->getScreenshot() !== null): ?>
                        <img class="thumb" src="<?= e(url('/uploads/' . $command->getScreenshot())) ?>" alt="<?= e($command->getName()) ?>">
                    <?php else: ?>
                        <span class="muted">—</span>
                    <?php endif; ?>
                </td>
                <?php if ($isLoggedIn): ?>
                <td class="actions">
                    <a class="btn" href="<?= e(url('/commands/' . $command->getId() . '/edit')) ?>">Редагувати</a>
                    <form method="post" action="<?= e(url('/commands/' . $command->getId() . '/delete')) ?>">
                        <button type="submit" class="danger">Видалити</button>
                    </form>
                </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php if (count($commands) === 0): ?><p class="empty">Нічого не знайдено.</p><?php endif; ?>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
