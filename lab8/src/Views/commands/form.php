<?php $editing = $edit !== null; ?>
<section class="card">
    <h2><?= $editing ? 'Редагувати команду' : 'Додати команду' ?></h2>
    <form method="post" enctype="multipart/form-data"
          action="<?= e(url($editing ? '/commands/' . $edit->getId() . '/update' : '/commands')) ?>">
        <label for="name">Назва команди</label>
        <input type="text" id="name" name="name" value="<?= e($editing ? $edit->getName() : '') ?>" required>

        <label for="category_id">Категорія</label>
        <select id="category_id" name="category_id" required>
            <option value="">Оберіть категорію</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category->getId() ?>"<?= $editing && $edit->getCategory()->getId() === $category->getId() ? ' selected' : '' ?>>
                    <?= e($category->getName()) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="description">Призначення</label>
        <input type="text" id="description" name="description" value="<?= e($editing ? $edit->getDescription() : '') ?>" required>

        <label for="syntax">Синтаксис</label>
        <input type="text" id="syntax" name="syntax" value="<?= e($editing ? $edit->getSyntax() : '') ?>" required>

        <label for="screenshot">Скріншот (необов’язково)</label>
        <input type="file" id="screenshot" name="screenshot" accept="image/*">
        <?php if ($editing && $edit->getScreenshot() !== null): ?>
            <p class="current-image">Поточне зображення: <?= e($edit->getScreenshot()) ?></p>
        <?php endif; ?>

        <div>
            <button type="submit"><?= $editing ? 'Зберегти зміни' : 'Додати команду' ?></button>
            <?php if ($editing): ?>
                <a class="btn btn-light" href="<?= e(url('/commands')) ?>">Скасувати</a>
            <?php endif; ?>
        </div>
    </form>
</section>
