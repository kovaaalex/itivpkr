<?php
require_once 'config.php';

// Валидация входных параметров
$id = $_GET['id'] ?? 0;
$status = $_GET['status'] ?? '';

if (!validate_id($id) || !validate_status($status)) {
    header('Location: index.php');
    exit();
}

// Обновление статуса
$sql = "UPDATE tasks SET status = ? WHERE id = ?";
$params = [$status, $id];

if (db_query($sql, $params) > 0) {
    header('Location: index.php');
    exit();
} else {
    die('Ошибка при обновлении статуса задачи');
}
?>