<?php
// Скопируйте этот файл в config.php, заполните свои значения.
return [
    'host' => 'localhost',
    'port' => 3306,
    'database' => 'secret_santa',
    'user' => 'secret_santa',
    'password' => '',
    // Только для первого запуска. После создания администратора очистите оба поля.
    'initial_admin_email' => '',
    'initial_admin_password' => '', // уникальный пароль, 12–72 байта
    // SMTP с неявным TLS (обычно порт 465). При пустых полях почта не отправляется.
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => 465,
    'smtp_user' => '',
    'smtp_password' => '',
];
