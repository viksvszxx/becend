<?php
$title = 'Категорії';
$active = 'categories';
require __DIR__ . '/../layout/header.php';
?>
<section class="card">
    <h2>Пошук категорій</h2>
    <form method="get" action="<?= e(url('/categories')) ?>" class="search">
        <input type="text" name="q" value="<?= e($query) ?>" placeholder="Пошук за назвою...">
        <button type="submit">Знайти</button>
        <?php if ($query !== ''): ?>
            <a class="btn btn-light" href="<?= e(url('/categories')) ?>">Скинути</a>
        <?php endif; ?>
    </form>
    <?php if ($query !== ''): ?>
        <p class="result-info">Результати за запитом «<?= e($query) ?>»: знайдено <?= count($categories) ?>.</p>
    <?php endif; ?>
</section>

<?php if ($isLoggedIn): ?>
<section class="card">
    <?php if ($edit !== null): ?>
        <h2>Редагувати категорію</h2>
        <form method="post" action="<?= e(url('/categories/' . $edit->getId() . '/update')) ?>">
            <label for="name">Назва категорії</label>
            <input type="text" id="name" name="name" value="<?= e($edit->getName()) ?>" required>
            <div>
                <button type="submit">Зберегти зміни</button>
                <a class="btn btn-light" href="<?= e(url('/categories')) ?>">Скасувати</a>
            </div>
        </form>
    <?php else: ?>
        <h2>Додати категорію</h2>
        <form method="post" action="<?= e(url('/categories')) ?>">
            <label for="name">Назва категорії</label>
            <input type="text" id="name" name="name" required>
            <button type="submit">Додати категорію</button>
        </form>
    <?php endif; ?>
</section>
<?php else: ?>
<section class="card">
    <p class="notice">Щоб додавати, редагувати та видаляти категорії, <a href="<?= e(url('/login')) ?>">увійдіть</a> або <a href="<?= e(url('/register')) ?>">зареєструйтеся</a>.</p>
</section>
<?php endif; ?>

<section class="card">
    <h2>Категорії</h2>
    <table>
        <thead><tr><th>ID</th><th>Назва</th><?php if ($isLoggedIn): ?><th>Дії</th><?php endif; ?></tr></thead>
        <tbody>
        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= $category->getId() ?></td>
                <td><?= e($category->getName()) ?></td>
                <?php if ($isLoggedIn): ?>
                <td class="actions">
                    <a class="btn" href="<?= e(url('/categories/' . $category->getId() . '/edit')) ?>">Редагувати</a>
                    <form method="post" action="<?= e(url('/categories/' . $category->getId() . '/delete')) ?>">
                        <button type="submit" class="danger">Видалити</button>
                    </form>
                </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php if (count($categories) === 0): ?><p class="empty">Нічого не знайдено.</p><?php endif; ?>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
