<?php
require_once 'config.php';

// Проверяем, передан ли ID
if (!isset($_GET['id']) || !validate_id($_GET['id'])) {
    die("❌ Неверный ID статьи");
}

$id = (int)$_GET['id'];

// Получаем данные статьи
$task = db_fetch_one("SELECT * FROM tasks WHERE id = ?", [$id]);

if (!$task) {
    die("❌ Статья не найдена");
}

// Обработка формы редактирования
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $keywords = trim($_POST['keywords'] ?? '');
    $status = $_POST['status'] ?? 'Не выполнена';

    // Валидация
    if (!validate_text($title, 255) || empty($title)) {
        $error = "Название обязательно и не должно превышать 255 символов";
    } elseif (!validate_text($description, 500)) {
        $error = "Описание не должно превышать 500 символов";
    } elseif (!validate_text($content, 5000)) {
        $error = "Содержание не должно превышать 5000 символов";
    } elseif (!validate_text($keywords, 255)) {
        $error = "Ключевые слова не должны превышать 255 символов";
    } elseif (!validate_status($status)) {
        $error = "Неверный статус";
    } else {
        // Обновляем запись
        $sql = "UPDATE tasks SET title = ?, description = ?, content = ?, keywords = ?, status = ? WHERE id = ?";
        $result = db_query($sql, [$title, $description, $content, $keywords, $status, $id]);
        
        if ($result) {
            header("Location: index.php?message=updated");
            exit;
        } else {
            $error = "Ошибка при обновлении статьи";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать статью</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Редактировать статью</h1>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= safe_output($error) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label for="title" class="form-label">Название *</label>
                <input type="text" class="form-control" id="title" name="title" 
                       value="<?= safe_output($task['title']) ?>" required maxlength="255">
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Описание</label>
                <textarea class="form-control" id="description" name="description" 
                          rows="3" maxlength="500"><?= safe_output($task['description']) ?></textarea>
            </div>
            
            <div class="mb-3">
                <label for="content" class="form-label">Содержание</label>
                <textarea class="form-control" id="content" name="content" 
                          rows="6" maxlength="5000"><?= safe_output($task['content']) ?></textarea>
            </div>
            
            <div class="mb-3">
                <label for="keywords" class="form-label">Ключевые слова</label>
                <input type="text" class="form-control" id="keywords" name="keywords" 
                       value="<?= safe_output($task['keywords']) ?>" maxlength="255">
                <div class="form-text">Через запятую</div>
            </div>
            
            <div class="mb-3">
                <label for="status" class="form-label">Статус</label>
                <select class="form-select" id="status" name="status">
                    <option value="Не выполнена" <?= $task['status'] === 'Не выполнена' ? 'selected' : '' ?>>Не выполнена</option>
                    <option value="Выполнена" <?= $task['status'] === 'Выполнена' ? 'selected' : '' ?>>Выполнена</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Сохранить изменения</button>
            <a href="index.php" class="btn btn-secondary">Отмена</a>
        </form>
    </div>
</body>
</html>