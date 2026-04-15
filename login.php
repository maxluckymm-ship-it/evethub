<?php
include 'config.php';

$error = ''; // Инициализируем ошибку

// Проверяем, что форма отправлена
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    try {
        // Запрос к базе
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Проверяем пароль и существование пользователя
        if ($user && password_verify($password, $user['password'])) {
            // Проверяем подтверждение email
            if (!$user['email_confirmed']) {
                $error = "Подтвердите email. Проверьте почту.";
            } else {
                // Всё ок — логиним
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                
                if ($user['role'] === 'admin') {
                    header('Location: admin/');
                } elseif ($user['role'] === 'performer') {
                    header('Location: cabinet/');
                } else {
                    header('Location: index.php');
                }
                exit;
            }
        } else {
            $error = "Неверный email или пароль";
        }
    } catch (Exception $e) {
        $error = "Ошибка входа. Попробуйте позже.";
        error_log("Login error: " . $e->getMessage());
    }
}
?>

<?php include 'header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="text-center mb-4">Вход в аккаунт</h2>

        <?php if (isset($error) && $error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label>Пароль</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-pink">Войти</button>
            </div>
        </form>

        <p class="mt-3 text-center">
            <a href="register.php">Нет аккаунта? Зарегистрироваться</a>
        </p>
    </div>
</div>

<?php include 'footer.php'; ?>