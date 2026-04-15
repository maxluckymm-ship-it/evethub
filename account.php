<?php
include 'config.php';
include 'header.php';

// Проверяем, что пользователь вошёл
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: login.php');
    exit;
}

// Получаем данные пользователя
$stmt = $pdo->prepare("SELECT email, name FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Получаем избранных исполнителей
$fav_stmt = $pdo->prepare("
    SELECT p.id, p.name, p.avatar_url, c.name as category_name 
    FROM favorites f
    JOIN performers p ON f.performer_id = p.id
    JOIN categories c ON p.category_id = c.id
    WHERE f.user_id = ?
    ORDER BY f.created_at DESC
");
$fav_stmt->execute([$_SESSION['user_id']]);
$favorites = $fav_stmt->fetchAll();
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Мой аккаунт</h2>

    <div class="row">
        <!-- Профиль пользователя -->
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Привет, <?= htmlspecialchars($user['name'] ?? 'Пользователь') ?>!</h5>
                    <p class="text-muted"><?= htmlspecialchars($user['email']) ?></p>
                    <a href="change-password.php" class="btn btn-outline-pink btn-sm">Сменить пароль</a>
                </div>
            </div>
        </div>

        <!-- Избранные исполнители -->
        <div class="col-md-8">
            <h4>Избранные исполнители</h4>
            <?php if (count($favorites) === 0): ?>
                <p class="text-muted">У вас пока нет избранных</p>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($favorites as $f): ?>
                        <div class="col-6 col-md-4 text-center">
                            <a href="profile.php?id=<?= $f['id'] ?>">
                                <img src="<?= htmlspecialchars($f['avatar_url']) ?>" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                <p class="mt-1 small"><?= htmlspecialchars(shorten($f['name'], 10)) ?></p>
                            </a>
                            <form method="POST" action="remove-favorite.php" class="d-inline">
                                <input type="hidden" name="performer_id" value="<?= $f['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger">×</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="mt-3">
                    <a href="favorites.php" class="btn btn-pink">Перейти к списку</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<?php
function shorten($text, $length) {
    return strlen($text) > $length ? mb_substr($text, 0, $length) . '...' : $text;
}
?>