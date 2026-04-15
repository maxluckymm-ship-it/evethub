<?php
include 'config.php';

if ($_SESSION['role'] !== 'user') {
    die("Доступ запрещён");
}

$performer_id = (int)$_POST['performer_id'];

$pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND performer_id = ?")
    ->execute([$_SESSION['user_id'], $performer_id]);

header('Location: ' . $_SERVER['HTTP_REFERER'] ?? 'favorites.php');
exit;
?>