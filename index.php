<?php
require_once 'config.php';

// Получение всех задач из базы данных
$tasks = db_fetch_all("SELECT * FROM tasks ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager - Главная</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .completed {color: #6c757d; }
        .task-table { margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h1 class="mb-4">База знаний</h1>
        
        <a href="add.php" class="btn btn-primary mb-3">Добавить новую статью</a>
        
        <?php if (count($tasks) > 0): ?>
        <table class="table table-striped task-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Описание</th>
                    <th>Содержание</th>
                    <th>Статус</th>
                    <th>Дата создания</th>
                    <th>Ключевые слова</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                <tr class="<?= $task['status'] === 'Выполнена' ? 'completed' : '' ?>">
                    <td><?= safe_output($task['id']) ?></td>
                    <td><?= safe_output($task['title']) ?></td>
                    <td><?= safe_output(mb_strimwidth($task['description'], 0, 50, "...")) ?></td>
                    <td><?= safe_output(mb_strimwidth($task['content'], 0, 50, "...")) ?></td>
                    <td><?= safe_output($task['status']) ?></td>
                    <td><?= safe_output($task['created_at']) ?></td>
                    <td><?= safe_output($task['keywords']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= safe_output($task['id']) ?>" class="btn btn-sm btn-warning">Редактировать</a>
                        <a href="update_status.php?id=<?= safe_output($task['id']) ?>&status=<?= $task['status'] === 'Выполнена' ? 'Не выполнена' : 'Выполнена' ?>" class="btn btn-sm btn-success">
                            <?= $task['status'] === 'Выполнена' ? 'Отметить невыполненной' : 'Отметить выполненной' ?>
                        </a>
                        <a href="delete.php?id=<?= safe_output($task['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Вы уверены?')">Удалить</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="alert alert-info">Статьи не найдены. Добавьте первую статью!</div>
        <?php endif; ?>
    </div>
</body>
</html>