<?php
$host = 'localhost';
$db   = 'j07330371_event';
$user = 'j07330371_enent';
$pass = 'dfkthbz080581';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}

// ✅ Безопасный старт сессии
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>