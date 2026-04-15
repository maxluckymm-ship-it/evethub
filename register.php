<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// Подключаем конфиг и функцию отправки
include 'config.php';
require_once 'sendmail.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'] === 'performer' ? 'performer' : 'user';

    // Проверка чекбокса согласия
    if (!isset($_POST['agree'])) {
        $error = "Вы должны принять политику конфиденциальности.";
    }

    if (!$error) {
        try {
            // Генерация токена
            $token = sha1(uniqid(mt_rand(), true));
            $expires = date('Y-m-d H:i:s', strtotime('+24 hours'));

            // Вставляем пользователя
            $stmt = $pdo->prepare("INSERT INTO users (email, password, role, confirm_token, confirm_expires) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$email, $password, $role, $token, $expires]);

            $user_id = $pdo->lastInsertId();

            // Если исполнитель — создаём профиль
            if ($role === 'performer') {
                $pdo->prepare("INSERT INTO performers (user_id, name) VALUES (?, ?)")
                    ->execute([$user_id, 'Новый исполнитель']);
            }

            // Отправляем письмо через PHPMailer
            if (sendConfirmationEmail($email, $token)) {
                $success = "Вам на почту отправлено письмо для подтверждения регистрации.";
            } else {
                $error = "Регистрация прошла, но письмо не отправлено. Обратитесь к администратору.";
            }

        } catch (PDOException $e) {
            // Обработка дубликата email
            if ($e->getCode() == 23000 && (strpos($e->getMessage(), 'email') !== false || strpos($e->getMessage(), 'UNIQUE') !== false)) {
                $error = "Этот email уже зарегистрирован.";
            } else {
                $error = "Ошибка при регистрации. Попробуйте позже.";
                error_log("DB Error: " . $e->getMessage());
            }
        } catch (Exception $e) {
            $error = "Произошла ошибка. Попробуйте позже.";
            error_log("General Error: " . $e->getMessage());
        }
    }
}
?>

<?php include 'header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="text-center mb-4">Регистрация</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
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

            <div class="mb-3">
                <label>Я хочу зарегистрироваться как</label>
                <select name="role" class="form-select">
                    <option value="user">Клиент (ищу исполнителя)</option>
                    <option value="performer">Исполнитель (предлагаю услуги)</option>
                </select>
            </div>

            <!-- Чекбокс согласия -->
            <div class="mb-3 form-check">
                <input type="checkbox" name="agree" class="form-check-input" id="agree" required>
                <label class="form-check-label" for="agree">
                    Я ознакомился(лась) с 
                    <a href="#" data-bs-toggle="modal" data-bs-target="#privacyModal">политикой конфиденциальности</a> 
                    и даю согласие на обработку данных
                </label>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-pink">Зарегистрироваться</button>
            </div>
        </form>

        <p class="mt-3 text-center">
            <a href="login.php">Уже есть аккаунт? Войти</a>
        </p>
    </div>
</div>

<!-- Модальное окно политики -->
<div class="modal fade" id="privacyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Политика обработки данных</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>Дата:</strong> <?= date('d.m.Y') ?></p>

                <h6>1. Общие положения</h6>
                <p>Документ соответствует законодательству РФ в области персональных данных.</p>

                <h6>2. Сбор данных</h6>
                <ul>
                    <li>Email, пароль — для авторизации</li>
                    <li>Имя, телефон, город — если вы исполнитель</li>
                    <li>IP-адрес — для безопасности</li>
                </ul>

                <h6>3. Цели использования</h6>
                <ul>
                    <li>Регистрация и вход</li>
                    <li>Связь между клиентами и исполнителями</li>
                    <li>Уведомления и обратная связь</li>
                </ul>

                <h6>4. Защита данных</h6>
                <p>Пароли хранятся в зашифрованном виде. Доступ к базе ограничен.</p>

                <h6>5. Ваши права</h6>
                <p>Вы можете:</p>
                <ul>
                    <li>Запросить свои данные</li>
                    <li>Требовать их исправления или удаления</li>
                    <li>Отозвать согласие, удалив аккаунт</li>
                </ul>

                <p><strong>Контакт:</strong> <a href="mailto:admin@event.stmrental.ru">admin@event.stmrental.ru</a></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>