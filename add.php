<?php
require_once 'config.php';

$title = $description = $content = $keywords = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $keywords = trim($_POST['keywords'] ?? '');
    $status = 'Не выполнена';
    
    // Валидация данных
    if (empty($title)) {
        $error = 'Название задачи обязательно для заполнения';
    } elseif (!validate_text($title, 255)) {
        $error = 'Название слишком длинное (максимум 255 символов)';
    } elseif (!validate_text($description, 1000)) {
        $error = 'Описание слишком длинное (максимум 1000 символов)';
    } elseif (!validate_text($content, 5000)) {
        $error = 'Содержание слишком длинное (максимум 5000 символов)';
    } elseif (!validate_text($keywords, 255)) {
        $error = 'Ключевые слова слишком длинные (максимум 255 символов)';
    } else {
        // Безопасный запрос с подготовленными statement
        $sql = "INSERT INTO tasks (title, description, content, status, keywords) VALUES (?, ?, ?, ?, ?)";
        $params = [$title, $description, $content, $status, $keywords];
        
        if (db_query($sql, $params) > 0) {
            header('Location: index.php');
            exit();
        } else {
            $error = 'Ошибка при добавлении задачи';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить статью</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1 class="mb-4">Добавить новую статью</h1>
        
        <?php if ($error): ?>
        <div class="alert alert-danger"><?= safe_output($error) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label for="title" class="form-label">Название статьи *</label>
                <input type="text" class="form-control" id="title" name="title" value="<?= safe_output($title) ?>" required maxlength="255">
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Описание статьи</label>
                <textarea class="form-control" id="description" name="description" rows="3" maxlength="1000"><?= safe_output($description) ?></textarea>
            </div>
            
            <div class="mb-3">
                <label for="content" class="form-label">Содержание статьи</label>
                <textarea class="form-control" id="content" name="content" rows="5" maxlength="5000"><?= safe_output($content) ?></textarea>
            </div>
            
            <div class="mb-3">
                <label for="keywords" class="form-label">Ключевые слова (через запятую)</label>
                <input type="text" class="form-control" id="keywords" name="keywords" value="<?= safe_output($keywords) ?>" maxlength="255">
            </div>
            
            <button type="submit" class="btn btn-primary">Добавить статью</button>
            <a href="index.php" class="btn btn-secondary">Отмена</a>
        </form>
    </div>
</body>
</html>