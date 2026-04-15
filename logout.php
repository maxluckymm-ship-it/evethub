<?php
// logout.php

// Убедимся, что сессия начата
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Логируем выход (опционально)
error_log("Пользователь вышел: " . ($_SESSION['user_id'] ?? 'unknown'));

// Уничтожаем все данные сессии
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Уничтожаем сессию
session_destroy();

// Перенаправляем на главную
header('Location: /');
exit;
?>