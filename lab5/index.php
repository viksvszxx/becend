<?php
require_once __DIR__ . '/bootstrap.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

function formError(?array $flash, string $form): ?string {
    if ($flash !== null && $flash['type'] === 'error' && $flash['form'] === $form) {
        return $flash['message'];
    }
    return null;
}

$categories = $repository->getCategories();
$commands = $repository->findAll();

$editType = $_GET['edit'] ?? '';
$editId = (int) ($_GET['id'] ?? 0);
$editCategory = $editType === 'category' ? $repository->findCategoryById($editId) : null;
$editCommand = $editType === 'command' ? $repository->findById($editId) : null;
$editExample = $editType === 'example' ? $repository->findExampleById($editId) : null;
$exampleOwner = $editExample ? $repository->findCommandByExampleId($editId) : null;
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Довідник консольних команд</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="hero">
    <div class="container">
        <h1>Довідник консольних команд ОС Windows</h1>
        <p class="subtitle">Категорії, команди та приклади їх застосування.</p>
    </div>
</header>

<div class="container content">

    <?php if ($flash !== null && $flash['form'] === ''): ?>
        <div class="<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <div class="card" id="category">
        <h2><?= $editCategory ? 'Редагувати категорію' : 'Додати категорію' ?></h2>
        <?php if ($error = formError($flash, 'category')): ?>
            <div class="error"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post" action="category_actions.php">
            <input type="hidden" name="action"
                   value="<?= $editCategory ? 'update' : 'add' ?>">
            <input type="hidden" name="id" value="<?= $editCategory?->getId() ?>">

            <label for="category_name">Назва категорії</label>
            <input type="text" id="category_name" name="name" required
                   value="<?= e($editCategory?->getName() ?? '') ?>">
            <br>
            <button type="submit">
                <?= $editCategory ? 'Зберегти зміни' : 'Додати категорію' ?>
            </button>
            <?php if ($editCategory): ?>
                <a class="btn btn-light" href="index.php">Скасувати</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card" id="command">
        <h2><?= $editCommand ? 'Редагувати команду' : 'Додати команду' ?></h2>
        <?php if ($error = formError($flash, 'command')): ?>
            <div class="error"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post" action="command_actions.php" enctype="multipart/form-data">
            <input type="hidden" name="action"
                   value="<?= $editCommand ? 'update' : 'add' ?>">
            <input type="hidden" name="id" value="<?= $editCommand?->getId() ?>">

            <label for="command_name">Назва команди</label>
            <input type="text" id="command_name" name="name" required
                   value="<?= e($editCommand?->getName() ?? '') ?>">

            <label for="command_category">Категорія</label>
            <select id="command_category" name="category_id" required>
                <option value="">Оберіть категорію</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category->getId() ?>"
                        <?= $editCommand?->getCategory()->getId() === $category->getId()
                            ? 'selected' : '' ?>>
                        <?= e($category->getName()) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="command_description">Призначення</label>
            <input type="text" id="command_description" name="description" required
                   value="<?= e($editCommand?->getDescription() ?? '') ?>">

            <label for="command_syntax">Синтаксис</label>
            <input type="text" id="command_syntax" name="syntax" required
                   value="<?= e($editCommand?->getSyntax() ?? '') ?>">

            <label for="command_screenshot">Скріншот (необов’язково)</label>
            <input type="file" id="command_screenshot" name="screenshot"
                   accept="image/jpeg,image/png,image/webp">
            <?php if ($editCommand?->getScreenshot() !== null): ?>
                <p class="current-image">
                    Поточне зображення збережено. Щоб замінити його, оберіть новий файл.
                </p>
            <?php endif; ?>
            <br>
            <button type="submit">
                <?= $editCommand ? 'Зберегти зміни' : 'Додати команду' ?>
            </button>
            <?php if ($editCommand): ?>
                <a class="btn btn-light" href="index.php">Скасувати</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card" id="example">
        <h2><?= $editExample ? 'Редагувати приклад' : 'Додати приклад застосування' ?></h2>
        <?php if ($error = formError($flash, 'example')): ?>
            <div class="error"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post" action="example_actions.php">
            <input type="hidden" name="action"
                   value="<?= $editExample ? 'update' : 'add' ?>">
            <input type="hidden" name="id" value="<?= $editExample?->getId() ?>">

            <?php if ($editExample): ?>
                <label>Команда</label>
                <p><code><?= e($exampleOwner->getName()) ?></code></p>
            <?php else: ?>
                <label for="example_command">Команда</label>
                <select id="example_command" name="command_id" required>
                    <option value="">Оберіть команду</option>
                    <?php foreach ($commands as $command): ?>
                        <option value="<?= $command->getId() ?>">
                            <?= e($command->getName()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>

            <label for="example_description">Опис</label>
            <input type="text" id="example_description" name="description" required
                   value="<?= e($editExample?->getDescription() ?? '') ?>">

            <label for="example_code">Код</label>
            <input type="text" id="example_code" name="code" required
                   value="<?= e($editExample?->getCode() ?? '') ?>">
            <br>
            <button type="submit">
                <?= $editExample ? 'Зберегти зміни' : 'Додати приклад' ?>
            </button>
            <?php if ($editExample): ?>
                <a class="btn btn-light" href="index.php">Скасувати</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>Категорії</h2>
        <table>
            <tr><th>ID</th><th>Назва</th><th>Дії</th></tr>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= $category->getId() ?></td>
                    <td><?= e($category->getName()) ?></td>
                    <td class="actions">
                        <a class="btn"
                           href="index.php?edit=category&id=<?= $category->getId() ?>#category">
                            Редагувати</a>
                        <form method="post" action="category_actions.php">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id"
                                   value="<?= $category->getId() ?>">
                            <button type="submit" class="danger">Видалити</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="card">
        <h2>Команди</h2>
        <table>
            <tr>
                <th>ID</th><th>Назва</th><th>Категорія</th><th>Призначення</th>
                <th>Синтаксис</th><th>Скріншот</th><th>Дії</th>
            </tr>
            <?php foreach ($commands as $command): ?>
                <tr>
                    <td><?= $command->getId() ?></td>
                    <td><?= e($command->getName()) ?></td>
                    <td><?= e($command->getCategory()->getName()) ?></td>
                    <td><?= e($command->getDescription()) ?></td>
                    <td><code><?= e($command->getSyntax()) ?></code></td>
                    <td>
                        <?php if ($command->getScreenshot() !== null): ?>
                            <img class="thumb" alt="Скріншот"
                                 src="uploads/<?= e($command->getScreenshot()) ?>">
                        <?php else: ?>
                            <span class="muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="actions">
                        <a class="btn"
                           href="index.php?edit=command&id=<?= $command->getId() ?>#command">
                            Редагувати</a>
                        <form method="post" action="command_actions.php">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id"
                                   value="<?= $command->getId() ?>">
                            <button type="submit" class="danger">Видалити</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="card">
        <h2>Приклади застосування</h2>
        <table>
            <tr>
                <th>ID</th><th>Команда</th><th>Опис</th><th>Код</th><th>Дії</th>
            </tr>
            <?php foreach ($commands as $command): ?>
                <?php foreach ($command->getExamples() as $example): ?>
                    <tr>
                        <td><?= $example->getId() ?></td>
                        <td><?= e($command->getName()) ?></td>
                        <td><?= e($example->getDescription()) ?></td>
                        <td><code><?= e($example->getCode()) ?></code></td>
                        <td class="actions">
                            <a class="btn"
                               href="index.php?edit=example&id=<?= $example->getId() ?>#example">
                                Редагувати</a>
                            <form method="post" action="example_actions.php">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id"
                                       value="<?= $example->getId() ?>">
                                <button type="submit" class="danger">Видалити</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </table>
    </div>
</div>
</body>
</html>
