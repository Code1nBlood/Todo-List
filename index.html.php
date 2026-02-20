<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
</head>
<body>
    <h1>Todo List</h1>

    <form action="/tasks" method="post">
        <input type="text" name="title" placeholder="Новая задача" required>
        <button type="submit">Добавить</button>
    </form>

    <div>
        <?php foreach ($tasks as $task): ?>
            <div class ="task <?= $task -> isCompleted() ? 'completed' : '' ?>">
                <?=  htmlspecialchars($task -> getTitle()) ?>
                <?php if ($task -> isCompleted()): ?>
                    <form action="/tasks/uncomplete" method="post" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $task -> getId() ?>">
                        <button type="submit">Отменить</button>
                    </form>
                <?php else: ?>
                    <form action="/tasks/complete" method="post" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $task -> getId() ?>">
                        <button type="submit">Выполнить</button>
                    </form>
                <?php endif; ?>

                <form action="/tasks/delete" method="post" style="display:inline;">
                    <input type="hidden" name = 'id' value="<?=  $task-> getId() ?>">
                    <button type= "submit">Удалить</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>