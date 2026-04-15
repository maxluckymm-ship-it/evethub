<?php
// Включим вывод ошибок
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Подключаемся к БД
include 'config.php';

// Данные для админа
$email = 'admin@example.com';
$password = 'admin123'; // простой пароль
$role = 'admin';

try {
    // Удаляем старого админа, если есть
    $pdo->prepare("DELETE FROM users WHERE email = ?")->execute([$email]);

    // Хешируем пароль САМИМ PHP — без риска ошибки
    $hash = password_hash($password, PASSWORD_DEFAULT);
    
    // Вставляем нового админа
    $stmt = $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, ?)");
    $stmt->execute([$email, $hash, $role]);

    echo "✅ Администратор создан!<br>";
    echo "Email: $email<br>";
    echo "Пароль: $password<br>";
    echo "Хеш: " . htmlspecialchars($hash) . "<br>";
    echo "Длина хеша: " . strlen($hash) . "<br>";

} catch (Exception $e) {
    echo "❌ Ошибка: " . $e->getMessage();
}
?>