<?php
require_once 'config.php';

// Валидация ID
$id = $_GET['id'] ?? 0;

if (!validate_id($id)) {
    header('Location: index.php');
    exit();
}

// Удаление задачи
$sql = "DELETE FROM tasks WHERE id = ?";
$params = [$id];

if (db_query($sql, $params) > 0) {
    header('Location: index.php');
    exit();
} else {
    die('Ошибка при удалении задачи');
}
?>