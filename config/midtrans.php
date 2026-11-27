<?php
return [
    'server_key' => env('MIDTRANS_SERVER_KEY'),
    'production' => env('MIDTRANS_IS_PRODUCTION', true),
    'notify_url' => env('MIDTRANS_NOTIFICATION_URL'),
    'telegram_token' => env('TELEGRAM_BOT_TOKEN'),
    'telegram_chat' => env('TELEGRAM_CHAT_ID'),
];
