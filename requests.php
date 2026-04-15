<?php
// Включаем ошибки
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Сессия
session_start();

// Проверка: только для исполнителей
if ($_SESSION['role'] !== 'performer') {
    header('Location: login.php');
    exit;
}

// Подключаем БД
require_once 'config.php';

// Логируем доступ
file_put_contents('/home/users/j/j07330371/logs/requests.log',
    date('Y-m-d H:i:s') . " | Загрузка заявок для user_id={$_SESSION['user_id']}\n", FILE_APPEND);

// Получаем заявки
try {
    $stmt = $pdo->prepare("
        SELECT 
            r.id,
            r.message,
            r.status,
            r.created_at,
            u.name AS client_name,
            u.email AS client_email
        FROM requests r
        JOIN users u ON r.user_id = u.id
        WHERE r.performer_id = ?
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    file_put_contents('/home/users/j/j07330371/logs/requests.log',
        "❌ Ошибка запроса: " . $e->getMessage() . "\n", FILE_APPEND);
    $requests = [];
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заявки — EVENT.Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=1776019533">
</head>
<body>
    <!-- Хедер -->
    <?php include 'header.php'; ?>

    <div class="container my-5">
        <h2>📬 Входящие заявки</h2>

        <?php if (empty($requests)): ?>
            <div class="alert alert-info">Пока нет заявок от клиентов</div>
        <?php else: ?>
            <div class="list-group">
                <?php foreach ($requests as $r): ?>
                    <div class="list-group-item mb-3">
                        <h5><?= htmlspecialchars($r['client_name']) ?></h5>
                        <p><?= htmlspecialchars($r['message']) ?></p>
                        <small class="text-muted">
                            <?= date('d.m.Y H:i', strtotime($r['created_at'])) ?>
                            • Статус: <span class="badge bg-<?= $r['status'] === 'new' ? 'primary' : 'success' ?>">
                                <?= $r['status'] === 'new' ? 'Новая' : 'Обработана' ?>
                            </span>
                        </small>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <a href="index.php" class="btn btn-pink mt-4">← Назад</a>
    </div>

    <!-- Футер -->
    <?php include 'footer.php'; ?>
</body>
</html>