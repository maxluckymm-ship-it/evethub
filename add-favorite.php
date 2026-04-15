<?php
include 'config.php';

if ($_SESSION['role'] !== 'user') {
    die("Только для клиентов");
}

$performer_id = (int)$_POST['performer_id'];

// Проверим, существует ли исполнитель
$stmt = $pdo->prepare("SELECT id FROM performers WHERE id = ?");
$stmt->execute([$performer_id]);
if (!$stmt->fetch()) {
    die("Исполнитель не найден");
}

try {
    $pdo->prepare("INSERT IGNORE INTO favorites (user_id, performer_id) VALUES (?, ?)")
        ->execute([$_SESSION['user_id'], $performer_id]);
} catch (Exception $e) {
    die("Ошибка: " . $e->getMessage());
}

header('Location: ' . $_SERVER['HTTP_REFERER'] ?? 'index.php');
exit;
?>