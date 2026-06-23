<?php

return [
    // Your cwk_test_… (sandbox) or cwk_live_… (live) secret key.
    'secret_key' => env('COINWAKA_SECRET_KEY'),

    // The signing secret of the webhook endpoint you registered in the Coinwaka
    // console (points at the route below).
    'webhook_secret' => env('COINWAKA_WEBHOOK_SECRET'),

    // API base URL. Test vs live is selected by the key prefix.
    'base_url' => env('COINWAKA_BASE_URL', 'https://api.coinwaka.com/v1'),

    // The package registers POST {webhook_path} and verifies signatures, then
    // dispatches Coinwaka\Laravel\Events\CoinwakaWebhookReceived.
    'webhook_path' => env('COINWAKA_WEBHOOK_PATH', 'coinwaka/webhook'),
];
