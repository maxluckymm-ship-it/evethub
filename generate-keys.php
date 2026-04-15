<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', '/home/users/j/j07330371/logs/php-error.log');

echo "<h2> Генерация VAPID-ключей (упрощённая версия)</h2>";

$webpush_dir = '/home/users/j/j07330371/domains/event.stmrental.ru/vendor/webpush/';
echo "<p><strong>Путь:</strong> " . htmlspecialchars($webpush_dir) . "</p>";

if (!is_dir($webpush_dir)) {
    die("<p style='color: red;'> Папка не найдена</p>");
}

$files = [
    'SubscriptionInterface.php',
    'Utils.php',
    'Subscription.php',
    'VapidKeys.php',
    'WebPush.php'
];

foreach ($files as $file) {
    $path = $webpush_dir . $file;
    if (!file_exists($path)) {
        die("<p style='color: red;'> Не найден: <b>" . htmlspecialchars($path) . "</b></p>");
    }
    require_once $path;
    echo "<p> Подключён: <b>$file</b></p>";
}

if (!class_exists('Minishlink\WebPush\VapidKeys')) {
    die("<p style='color: red;'> Класс Minishlink\\WebPush\\VapidKeys не загрузился</p>");
}

try {
    $keys = \Minishlink\WebPush\VapidKeys::generate();

    echo "<h3> Ваши VAPID-ключи успешно сгенерированы!</h3>";

    echo "<p><strong>Public Key:</strong><br>";
    echo "<code style='background: #f0f0f0; padding: 10px; display: block; word-break: break-all; font-size: 14px; margin: 5px 0; border-radius: 4px;'>";
    echo htmlspecialchars($keys->getPublicKey());
    echo "</code></p>";

    echo "<p><strong>Private Key:</strong><br>";
    echo "<code style='background: #f0f0f0; padding: 10px; display: block; word-break: break-all; font-size: 14px; margin: 5px 0; border-radius: 4px;'>";
    echo htmlspecialchars($keys->getPrivateKey());
    echo "</code></p>";

    echo "<p style='color: green;'> Отлично! Сохраните оба ключа.</p>";
    echo "<p><strong> Используйте их в WebPush:</strong></p>";
    echo "<pre style='background: #f8f9fa; padding: 10px; border-radius: 4px; overflow: auto;'>";
    echo "\$webPush = new WebPush([\n";
    echo "    'VAPID' => [\n";
    echo "        'subject' => 'mailto:admin@event.stmrental.ru',\n";
    echo "        'publicKey' => '{$keys->getPublicKey()}',\n";
    echo "        'privateKey' => '{$keys->getPrivateKey()}'\n";
    echo "    ]\n";
    echo "]);";
    echo "</pre>";

} catch (Exception $e) {
    error_log("Ошибка генерации: " . $e->getMessage());
    echo "<p style='color: red;'> Ошибка: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>