<?php
$title = 'Приклади';
$active = 'examples';
require __DIR__ . '/../layout/header.php';
$editing = $edit !== null;
?>
<section class="card">
    <h2>Пошук прикладів</h2>
    <form method="get" action="<?= e(url('/examples')) ?>" class="search">
        <input type="text" name="q" value="<?= e($query) ?>" placeholder="Пошук за описом чи кодом...">
        <button type="submit">Знайти</button>
        <?php if ($query !== ''): ?>
            <a class="btn btn-light" href="<?= e(url('/examples')) ?>">Скинути</a>
        <?php endif; ?>
    </form>
    <?php if ($query !== ''): ?>
        <p class="result-info">Результати за запитом «<?= e($query) ?>»: знайдено <?= count($items) ?>.</p>
    <?php endif; ?>
</section>

<?php if ($isLoggedIn): ?>
<section class="card">
    <h2><?= $editing ? 'Редагувати приклад' : 'Додати приклад застосування' ?></h2>
    <form method="post" action="<?= e(url($editing ? '/examples/' . $edit->getId() . '/update' : '/examples')) ?>">
        <?php if (!$editing): ?>
            <label for="command_id">Команда</label>
            <select id="command_id" name="command_id" required>
                <option value="">Оберіть команду</option>
                <?php foreach ($commands as $command): ?>
                    <option value="<?= $command->getId() ?>"><?= e($command->getName()) ?></option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>
        <label for="description">Опис</label>
        <input type="text" id="description" name="description" value="<?= e($editing ? $edit->getDescription() : '') ?>" required>
        <label for="code">Код</label>
        <input type="text" id="code" name="code" value="<?= e($editing ? $edit->getCode() : '') ?>" required>
        <div>
            <button type="submit"><?= $editing ? 'Зберегти зміни' : 'Додати приклад' ?></button>
            <?php if ($editing): ?>
                <a class="btn btn-light" href="<?= e(url('/examples')) ?>">Скасувати</a>
            <?php endif; ?>
        </div>
    </form>
</section>
<?php else: ?>
<section class="card">
    <p class="notice">Щоб додавати, редагувати та видаляти приклади, <a href="<?= e(url('/login')) ?>">увійдіть</a> або <a href="<?= e(url('/register')) ?>">зареєструйтеся</a>.</p>
</section>
<?php endif; ?>

<section class="card">
    <h2>Приклади застосування</h2>
    <table>
        <thead>
            <tr><th>ID</th><th>Команда</th><th>Опис</th><th>Код</th><?php if ($isLoggedIn): ?><th>Дії</th><?php endif; ?></tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= $item['example']->getId() ?></td>
                <td><?= e($item['command']?->getName()) ?></td>
                <td><?= e($item['example']->getDescription()) ?></td>
                <td><code><?= e($item['example']->getCode()) ?></code></td>
                <?php if ($isLoggedIn): ?>
                <td class="actions">
                    <a class="btn" href="<?= e(url('/examples/' . $item['example']->getId() . '/edit')) ?>">Редагувати</a>
                    <form method="post" action="<?= e(url('/examples/' . $item['example']->getId() . '/delete')) ?>">
                        <button type="submit" class="danger">Видалити</button>
                    </form>
                </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php if (count($items) === 0): ?><p class="empty">Нічого не знайдено.</p><?php endif; ?>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
