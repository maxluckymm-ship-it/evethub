<?php
if (function_exists('sodium_crypto_box_keypair')) {
    echo "<p style='color: green;'>✅ Расширение libsodium ДОСТУПНО</p>";
    echo "<p>Версия: " . SODIUM_LIBRARY_VERSION . "</p>";
} else {
    echo "<p style='color: red;'>❌ Расширение libsodium НЕДОСТУПНО</p>";
    
    // Проверим версию PHP
    echo "<p>Версия PHP: " . PHP_VERSION . "</p>";
    echo "<p>На хостинге может быть отключено.</p>";
}
?>