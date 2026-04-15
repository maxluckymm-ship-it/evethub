<?php
include 'config.php';

// Проверка метода и сессии
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    $_SESSION['error'] = "Только авторизованные клиенты могут оставлять отзывы.";
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
    exit;
}

// Получение данных
$performer_id = (int)$_POST['performer_id'];
$user_name = trim($_POST['user_name']);
$rating = (int)$_POST['rating'];
$text = trim($_POST['text']);

// Валидация
if (empty($user_name) || $rating < 1 || $rating > 5 || empty($text)) {
    $_SESSION['error'] = "Пожалуйста, заполните все поля корректно.";
    header("Location: " . ($_SERVER['HTTP_REFERER'] ?? "profile.php?id=$performer_id"));
    exit;
}

// Проверка: не оставлял ли пользователь уже отзыв
$stmt = $pdo->prepare("SELECT id FROM reviews WHERE performer_id = ? AND user_name = ?");
$stmt->execute([$performer_id, $user_name]);
if ($stmt->fetch()) {
    $_SESSION['error'] = "Вы уже оставили отзыв об этом исполнителе.";
    header("Location: profile.php?id=$performer_id");
    exit;
}

// Добавляем отзыв (статус — в ожидании)
try {
    $stmt = $pdo->prepare("INSERT INTO reviews (performer_id, user_name, rating, text, status) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->execute([$performer_id, $user_name, $rating, $text]);

    // Обновляем средний рейтинг исполнителя
    $avg = $pdo->prepare("SELECT AVG(rating) as avg_rating FROM reviews WHERE performer_id = ? AND status = 'approved'");
    $avg->execute([$performer_id]);
    $avg_rating = round($avg->fetchColumn() ?: 0, 1);

    $pdo->prepare("UPDATE performers SET rating = ? WHERE id = ?")->execute([$avg_rating, $performer_id]);

    $_SESSION['success'] = "Отзыв отправлен на модерацию. Спасибо!";
} catch (Exception $e) {
    $_SESSION['error'] = "Ошибка при сохранении отзыва.";
}

// Возвращаемся на страницу профиля
header("Location: profile.php?id=$performer_id");
exit;
?>