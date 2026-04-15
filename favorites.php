<?php
// ⚠️ ВАЖНО: сохранить как UTF-8 БЕЗ BOM

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$log_dir = '/home/users/j/j07330371/logs/';
$log_file = $log_dir . 'favorites_debug.log';
file_put_contents($log_file, "🌀 " . date('Y-m-d H:i:s') . " | СТАРТ favorites.php\n", FILE_APPEND);

if (!isset($_SESSION['user_id'])) {
    file_put_contents($log_file, "❌ user_id не установлен\n", FILE_APPEND);
    header('Location: login.php');
    exit;
}

if ($_SESSION['role'] !== 'user') {
    file_put_contents($log_file, "❌ Доступ запрещён: role=" . ($_SESSION['role'] ?? 'null') . "\n", FILE_APPEND);
    header('Location: login.php');
    exit;
}

if (!file_exists('config.php')) {
    file_put_contents($log_file, "❌ Не найден config.php\n", FILE_APPEND);
    die("❌ Не найден config.php");
}
include 'config.php';
file_put_contents($log_file, "✅ config.php подключен\n", FILE_APPEND);

if (!file_exists('header.php')) {
    file_put_contents($log_file, "❌ Не найден header.php\n", FILE_APPEND);
    die("❌ Не найден header.php");
}
include 'header.php';
file_put_contents($log_file, "✅ header.php подключен\n", FILE_APPEND);

// 🔽 Подключаем WebPush (вручную)
require_once '../vendor/autoload.php';
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

if (file_exists('sendmail.php')) {
    include 'sendmail.php';
    file_put_contents($log_file, "✅ sendmail.php подключен\n", FILE_APPEND);
} else {
    file_put_contents($log_file, "❌ sendmail.php не найден\n", FILE_APPEND);
    die("❌ Не найден sendmail.php. Проверь путь.");
}

try {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name AS category_name 
        FROM favorites f
        JOIN performers p ON f.performer_id = p.id
        JOIN categories c ON p.category_id = c.id
        WHERE f.user_id = ?
        ORDER BY f.created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $performers = $stmt->fetchAll();

    file_put_contents($log_file, "📌 Найдено избранных: " . count($performers) . "\n", FILE_APPEND);
} catch (Exception $e) {
    file_put_contents($log_file, "❌ Ошибка при получении избранных: " . $e->getMessage() . "\n", FILE_APPEND);
    $performers = [];
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_all'])) {
    file_put_contents($log_file, "📬 POST получен: form=send_all\n", FILE_APPEND);

    $message = trim($_POST['message']);
    if (empty($message)) {
        $error = "Введите сообщение";
        file_put_contents($log_file, "❌ Пустое сообщение\n", FILE_APPEND);
    } else {
        $sent_count = 0;

        foreach ($performers as $p) {
            try {
                // 1. Сохраняем заявку
                $pdo->prepare("
                    INSERT INTO requests (user_id, performer_id, message, status, created_at)
                    VALUES (?, ?, ?, 'pending', NOW())
                ")->execute([$_SESSION['user_id'], $p['id'], $message]);

                $sent_count++;
                file_put_contents($log_file, "✅ Заявка сохранена для performer_id={$p['id']}\n", FILE_APPEND);

                // 2. Получаем email исполнителя
                $stmt = $pdo->prepare("
                    SELECT u.email, u.id as user_id 
                    FROM users u 
                    JOIN performers pr ON u.id = pr.user_id 
                    WHERE pr.id = ?
                ");
                $stmt->execute([$p['id']]);
                $exec = $stmt->fetch();

                if ($exec && !empty($exec['email']) && filter_var($exec['email'], FILTER_VALIDATE_EMAIL)) {
                    file_put_contents($log_file, "📧 Отправляем на: {$exec['email']}\n", FILE_APPEND);

                    $result = sendRequestNotification(
                        $exec['email'],
                        $_SESSION['user_name'] ?? 'Клиент',
                        mb_strlen($message) > 50 ? mb_substr($message, 0, 50) . '...' : $message
                    );

                    if ($result) {
                        file_put_contents($log_file, "✅ Письмо отправлено\n", FILE_APPEND);
                    } else {
                        file_put_contents($log_file, "❌ sendRequestNotification вернула false\n", FILE_APPEND);
                    }
                }

                // 3. 🔔 Отправка PUSH-уведомления исполнителю
                if ($exec && $exec['user_id']) {
                    $stmt = $pdo->prepare("
                        SELECT endpoint, p256dh, auth 
                        FROM push_subscriptions 
                        WHERE user_id = ? AND role = 'performer'
                    ");
                    $stmt->execute([$exec['user_id']]);
                    $sub = $stmt->fetch();

                    if ($sub) {
                        $webPush = new WebPush([
                            'VAPID' => [
                                'subject' => 'mailto:admin@event.stmrental.ru',
                                'publicKey' => 'BJhR5p6DvZ_7Vv0e9QYgXb2qz4uJdOaTfYnLHwGxkK3c1mF2jXhW5t0K7vRl8vJZ6W8a2S7qVZ6yY9f1uP0A5Bw',
                                'privateKey' => 'UxL3Y9v7Q2vK2e9r7p3a1x5c7v8b3n5m9k2j4h7g6f5d4s3a2z1x9c8v7b6n5m4',
                            ],
                        ]);

                        $data = [
                            'title' => '📬 Новая заявка!',
                            'body' => 'У вас новая заявка от клиента.',
                            'url' => 'https://event.stmrental.ru/cabinet/requests.php'
                        ];

                        $subscription = Subscription::create([
                            'endpoint' => $sub['endpoint'],
                            'publicKey' => $sub['p256dh'],
                            'authToken' => $sub['auth'],
                        ]);

                        $webPush->queueNotification($subscription, json_encode($data));
                        $webPush->flush(); // Отправляем

                        file_put_contents($log_file, "✅ PUSH отправлен для user_id={$exec['user_id']}\n", FILE_APPEND);
                    } else {
                        file_put_contents($log_file, "⚠️ Нет подписки на push для user_id={$exec['user_id']}\n", FILE_APPEND);
                    }
                }
            } catch (Exception $e) {
                file_put_contents($log_file, "❌ Ошибка при обработке performer_id={$p['id']}: " . $e->getMessage() . "\n", FILE_APPEND);
            }
        }

        $success = "Заявка отправлена $sent_count исполнителям!";
    }
}

function shorten($text, $length) {
    return strlen($text) > $length ? mb_substr($text, 0, $length) . '...' : $text;
}
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Избранные исполнители</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if (count($performers) === 0): ?>
        <div class="text-center text-muted">
            <p>У вас пока нет избранных исполнителей</p>
            <a href="index.php" class="btn btn-pink">Найти исполнителей</a>
        </div>
    <?php else: ?>
        <div class="row g-4 mb-4">
            <?php foreach ($performers as $p): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <?php $avatar = !empty($p['avatar_url']) ? htmlspecialchars($p['avatar_url']) : '/img/default-avatar.jpg'; ?>
                        <img src="<?= $avatar ?>" 
                             class="card-img-top" 
                             style="height: 200px; object-fit: cover;" 
                             onerror="this.src='/img/default-avatar.jpg'; this.onerror=null;"
                             alt="Аватар">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
                            <p class="text-muted"><?= htmlspecialchars($p['category_name']) ?></p>
                            <p><?= htmlspecialchars(shorten($p['description'], 80)) ?></p>
                            <div class="mt-auto">
                                <form method="POST" action="remove-favorite.php" class="d-inline">
                                    <input type="hidden" name="performer_id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">×</button>
                                </form>
                                <a href="profile.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-pink ms-2">Профиль</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Форма массовой заявки -->
        <div class="card mb-4">
            <div class="card-body">
                <h5>Отправить заявку всем</h5>
                <form method="POST" onsubmit="return confirm('Отправить заявку <?= count($performers) ?> исполнителям?');">
                    <div class="mb-3">
                        <label for="message">Ваше сообщение</label>
                        <textarea name="message" id="message" class="form-control" rows="4" 
                                  placeholder="Опишите ваше событие..." required></textarea>
                    </div>
                    <button type="submit" name="send_all" class="btn btn-pink">
                        Отправить всем (<?= count($performers) ?>)
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>