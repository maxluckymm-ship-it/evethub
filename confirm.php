<?php
include 'config.php';

$token = $_GET['token'] ?? '';

if (empty($token)) {
    die("Неверная ссылка.");
}

// Ищем пользователя с таким токеном и сроком действия
$stmt = $pdo->prepare("SELECT * FROM users WHERE confirm_token = ? AND confirm_expires > NOW()");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    die("Ссылка недействительна или истекла.");
}

// Подтверждаем email
$pdo->prepare("UPDATE users SET email_confirmed = 1, confirm_token = NULL, confirm_expires = NULL WHERE id = ?")
    ->execute([$user['id']]);

// Сообщение
echo "<h1>✅ Email подтверждён!</h1>";
echo "<p>Теперь вы можете <a href='login.php'>войти в аккаунт</a>.</p>";