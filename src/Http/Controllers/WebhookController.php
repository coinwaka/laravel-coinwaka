<?php

declare(strict_types=1);

namespace Coinwaka\Laravel\Http\Controllers;

use Coinwaka\CoinwakaError;
use Coinwaka\Laravel\Events\CoinwakaWebhookReceived;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class WebhookController
{
    public function handle(Request $request): JsonResponse
    {
        $payload = $request->getContent();
        $signature = (string) $request->header('Coinwaka-Signature', '');
        $timestamp = (string) $request->header('Coinwaka-Timestamp', '');
        $secret = (string) config('coinwaka.webhook_secret', '');

        if ($secret === '') {
            return response()->json(['error' => 'webhook_not_configured'], 500);
        }

        try {
            $event = app('coinwaka')->webhooks()->verify($payload, $signature, $timestamp, $secret);
        } catch (CoinwakaError $e) {
            return response()->json(['error' => 'invalid_signature'], 400);
        }

        event(new CoinwakaWebhookReceived($event));

        return response()->json(['ok' => true]);
    }
}
