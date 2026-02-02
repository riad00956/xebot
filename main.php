<?php
$token = "8382603983:AAGEc_zAbcxwmAFjdgj7TElUtkblg8x5NVM";
$api_url = "https://api.telegram.org/bot" . $token;

// Get the update from Telegram
$content = file_get_contents("php://input");
$update = json_decode($content, true);

if (!$update) {
    exit;
}

$chat_id = $update["message"]["chat"]["id"];
$message = $update["message"]["text"];

// Simple Logic: Respond to /start
if ($message == "/start") {
    $reply = "Hello! I am your new PHP bot.";
    file_get_contents($api_url . "/sendMessage?chat_id=" . $chat_id . "&text=" . urlencode($reply));
}
?>

