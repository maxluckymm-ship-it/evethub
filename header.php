
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Свои в EVENT — Исполнители для праздников</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <!-- PWA -->
<link rel="manifest" href="/manifest.json">
<link rel="apple-touch-icon" href="/assets/icon-192.png">
<meta name="theme-color" content="#e83e8c">

<!-- Регистрация Service Worker -->
<script>
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('/service-worker.js')
      .then(reg => console.log('SW: зарегистрирован'))
      .catch(err => console.error('SW: ошибка', err));
  });
}
</script>
<script>
async function subscribeUser() {
  if (!('serviceWorker' in navigator) || !('PushManager' in window)) return;

  const permission = await Notification.requestPermission();
  if (permission !== 'granted') return;

  const reg = await navigator.serviceWorker.ready;
  const subscription = await reg.pushManager.subscribe({
    userVisibleOnly: true,
    applicationServerKey: 'BJhR5p6DvZ_7Vv0e9QYgXb2qz4uJdOaTfYnLHwGxkK3c1mF2jXhW5t0K7vRl8vJZ6W8a2S7qVZ6yY9f1uP0A5Bw'
  });

  fetch('save-subscription.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(subscription)
  });
}

window.addEventListener('load', subscribeUser);
</script>
        <style>
        /* Единый стиль для всех кнопок */
        .btn-pink {
            background-color: #d6336c;
            color: white;
            border: none;
            font-weight: 500;
        }
        .btn-pink:hover {
            background-color: #c02a5f;
            color: white;
        }
        .btn-outline-pink {
            color: #d6336c;
            border-color: #d6336c;
            font-weight: 500;
        }
        .btn-outline-pink:hover {
            background-color: #d6336c;
            color: white;
        }
        .navbar-brand {
            color: #d6336c !important;
            font-weight: bold;
        }
        .nav-link {
            color: #212529 !important;
        }
        .nav-link:hover {
            color: #d6336c !important;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <!-- Логотип -->
        <a class="navbar-brand" href="index.php">
    <span class="neon-logo">EVENT.Свои</span>
</a>

        <!-- Мобильное меню -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Меню -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <!-- Кнопки меню — стали розовыми -->
                <li class="nav-item">
                    <a class="btn btn-pink btn-sm me-2" href="/">Главная</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-pink btn-sm me-2" href="/#catalog">Каталог</a>
                </li>
                
                <li class="nav-item">
                    <a class="btn btn-pink btn-sm me-2" href="/#how-it-works">Как это работает</a>
                </li>
            </ul>

           <!-- Правая часть: Войти / Кабинет -->
<div class="d-flex">
    <!-- Показываем "Избранное" только для клиентов -->
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'user'): ?>
        <li class="nav-item">
            <a href="favorites.php" class="btn btn-outline-pink me-2">♡ Избранное</a>
        </li>
    <?php endif; ?>

    <!-- Если пользователь авторизован -->
    <?php if (isset($_SESSION['user_id'])): ?>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="/admin/" class="btn btn-outline-pink me-2">Админка</a>
        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'performer'): ?>
            <a href="/cabinet/" class="btn btn-outline-pink me-2">Личный кабинет</a>
        <?php else: ?>
            <a href="/account.php" class="btn btn-outline-pink me-2">Мой аккаунт</a>
        <?php endif; ?>
        <a href="/logout.php" class="btn btn-pink">Выход</a>
    <?php else: ?>
        <a href="/login.php" class="btn btn-pink">Войти</a>
    <?php endif; ?>
</div>
        </div>
    </div>
</nav>

    <div class="container my-4">
        </div>
    </div>
</nav>

    <div class="container my-4">