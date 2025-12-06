<?php
// === CONFIG ===
$token = "8443104327:AAE4nv1_oM032MVob3pp6YzDYnhy9B_LkTY"; // ← сюда вставь токен бота из BotFather, БЕЗ пробелов

// Читаем входящее обновление от Telegram
$update = json_decode(file_get_contents("php://input"), true);

// Если пришло сообщение
if (isset($update["message"])) {
    $chat_id = $update["message"]["chat"]["id"];
    $text    = trim($update["message"]["text"] ?? "");

    if ($text === "/start") {
        sendMessage($chat_id, "Привет! Бот успешно работает на Render.com 😊");
    } else {
        sendMessage($chat_id, "Ты написал: " . $text);
    }
}

// Функция отправки сообщения
function sendMessage($chat_id, $text) {
    global $token;

    $url = "https://api.telegram.org/bot" . $token . "/sendMessage";
    $params = [
        "chat_id" => $chat_id,
        "text"    => $text
    ];

    // Простейший запрос через file_get_contents
    $query = http_build_query($params);
    file_get_contents($url . "?" . $query);
}

// Telegram ждёт хоть какой-то ответ от вебхука
echo "OK";
