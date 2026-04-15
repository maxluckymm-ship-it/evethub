<?php
// Включаем отображение ошибок (на время отладки)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Подключаем конфигурацию и сессию
include 'config.php';
include 'header.php';

// Проверяем, вошёл ли пользователь
if (!isset($_SESSION['user_id'])) {
    die("Вы не авторизованы. <a href='login.php'>Войти</a>");
}

$error = $success = '';

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_password = trim($_POST['old_password'] ?? '');
    $new_password = trim($_POST['new_password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    // Проверка: заполнены ли поля
    if (empty($old_password)) {
        $error = "Введите старый пароль";
    } elseif (empty($new_password)) {
        $error = "Введите новый пароль";
    } elseif (empty($confirm_password)) {
        $error = "Подтвердите новый пароль";
    } elseif ($new_password !== $confirm_password) {
        $error = "Новые пароли не совпадают";
    } elseif (strlen($new_password) < 6) {
        $error = "Новый пароль должен быть не менее 6 символов";
    } else {
        // Получаем текущий хеш пароля из БД
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();

        if (!$user) {
            $error = "Пользователь не найден";
        } elseif (!password_verify($old_password, $user['password'])) {
            $error = "Старый пароль введён неверно";
        } else {
            // Хешируем новый пароль
            $new_hash = password_hash($new_password, PASSWORD_DEFAULT);

            // Обновляем пароль в базе
            $update = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            if ($update->execute([$new_hash, $_SESSION['user_id']])) {
                $success = "✅ Пароль успешно изменён!";
            } else {
                $error = "Не удалось обновить пароль";
            }
        }
    }
}
?>

<!-- HTML: Форма смены пароля -->
<div class="container my-5">
    <h2 class="text-center mb-4">Смена пароля</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <form method="POST">
                <div class="mb-3">
                    <label for="old_password" class="form-label">Старый пароль</label>
                    <input 
                        type="password" 
                        name="old_password" 
                        class="form-control" 
                        id="old_password" 
                        required>
                </div>

                <div class="mb-3">
                    <label for="new_password" class="form-label">Новый пароль</label>
                    <input 
                        type="password" 
                        name="new_password" 
                        class="form-control" 
                        id="new_password" 
                        minlength="6" 
                        required>
                </div>

                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Подтвердите новый пароль</label>
                    <input 
                        type="password" 
                        name="confirm_password" 
                        class="form-control" 
                        id="confirm_password" 
                        minlength="6" 
                        required>
                </div>

                <button type="submit" class="btn btn-pink w-100">Сменить пароль</button>
            </form>

            <div class="text-center mt-3">
                <a href="account.php" class="btn btn-outline-pink">← Назад в аккаунт</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>