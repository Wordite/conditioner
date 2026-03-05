<?php

$config = require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /');
    exit;
}

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $phone === '') {
    header('Location: /?status=error#contacts');
    exit;
}

$tg = $config['telegram'];

if ($tg['bot_token'] !== '' && $tg['chat_id'] !== '') {
    $text = "📩 *Новая заявка с сайта*\n\n"
        . "👤 *Имя:* " . $name . "\n"
        . "📞 *Телефон:* " . $phone . "\n"
        . ($email !== '' ? "✉️ *Email:* " . $email . "\n" : '')
        . ($message !== '' ? "💬 *Сообщение:* " . $message . "\n" : '');

    $url = 'https://api.telegram.org/bot' . $tg['bot_token'] . '/sendMessage';

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_POSTFIELDS => [
            'chat_id' => $tg['chat_id'],
            'text' => $text,
            'parse_mode' => 'Markdown',
        ],
    ]);
    curl_exec($ch);
    curl_close($ch);
}

header('Location: /?status=ok#contacts');
