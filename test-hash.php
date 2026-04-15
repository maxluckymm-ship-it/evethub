<?php
$correct_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
$password_from_form = 'admin123';

if (password_verify($password_from_form, $correct_hash)) {
    echo "✅ Хеш верный — пароль 'admin123' подходит.";
} else {
    echo "❌ Ошибка: хеш повреждён или кодировка сломана.";
}

echo "<br><b>Длина хеша:</b> " . strlen($correct_hash);
?>