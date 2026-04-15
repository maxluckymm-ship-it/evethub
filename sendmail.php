<?php
// Подключение PHPMailer
require_once __DIR__ . '/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/phpmailer/src/SMTP.php';
require_once __DIR__ . '/phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Лог-файл для отладки
$log_file = '/home/users/j/j07330371/logs/email.log';

/**
 * Отправка уведомления исполнителю
 */
function sendRequestNotification($to, $clientName, $preview) {
    global $log_file;
    
    $mail = new PHPMailer(true);
    
    try {
        // Настройки SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.yandex.ru';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'info@stmrental.ru';
        $mail->Password   = 'bnqmpyfchmoczkvz';  // Пароль приложения
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        $mail->CharSet = 'UTF-8';
        $mail->setFrom('info@stmrental.ru', 'EVENT.Hub');
        $mail->addAddress($to);
        
        $mail->isHTML(true);
        $mail->Subject = '🔔 Новая заявка от клиента';
        
        $mail->Body = "
            <h3>Новая заявка</h3>
            <p><strong>Клиент:</strong> {$clientName}</p>
            <blockquote style='color: #555; border-left: 3px solid #d6336c; padding-left: 10px;'>
                {$preview}
            </blockquote>
            <p><a href='https://event.stmrental.ru/cabinet/'>Перейти в кабинет</a></p>
        ";

        $mail->send();
        file_put_contents($log_file, date('Y-m-d H:i:s') . " | УСПЕХ | TO: $to\n", FILE_APPEND);
        return true;
        
    } catch (Exception $e) {
        $error_msg = "ОШИБКА | TO: $to | " . $mail->ErrorInfo . "\n";
        file_put_contents($log_file, date('Y-m-d H:i:s') . " | $error_msg", FILE_APPEND);
        return false;
    }
}

/**
 * Подтверждение email (если нужно)
 */
function sendConfirmationEmail($to, $token) {
    global $log_file;
    
    $mail = new PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.yandex.ru';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'info@stmrental.ru';
        $mail->Password   = 'bnqmpyfchmoczkvz';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        $mail->CharSet = 'UTF-8';
        $mail->setFrom('info@stmrental.ru', 'EVENT.Hub');
        $mail->addAddress($to);
        
        $mail->isHTML(true);
        $mail->Subject = 'Подтвердите email';
        $mail->Body = "
            <h1>Добро пожаловать!</h1>
            <p>Подтвердите email: 
               <a href='https://event.stmrental.ru/confirm.php?token=$token'>Подтвердить</a>
            </p>
        ";

        $mail->send();
        file_put_contents($log_file, date('Y-m-d H:i:s') . " | УСПЕХ | CONFIRM: $to\n", FILE_APPEND);
        return true;
        
    } catch (Exception $e) {
        $error_msg = "ОШИБКА | CONFIRM: $to | " . $mail->ErrorInfo . "\n";
        file_put_contents($log_file, date('Y-m-d H:i:s') . " | $error_msg", FILE_APPEND);
        return false;
    }
}
?>