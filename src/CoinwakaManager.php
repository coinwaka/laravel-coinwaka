<?php

declare(strict_types=1);

namespace Coinwaka\Laravel;

use Coinwaka\Coinwaka;

/**
 * Thin Laravel-facing wrapper so the Facade exposes the SDK's resource
 * namespaces as methods, e.g. Coinwaka::paymentIntents()->create([...]).
 */
class CoinwakaManager
{
    public function __construct(private Coinwaka $client)
    {
    }

    public function client(): Coinwaka
    {
        return $this->client;
    }

    public function paymentIntents(): \Coinwaka\PaymentIntents
    {
        return $this->client->paymentIntents;
    }

    public function paymentLinks(): \Coinwaka\PaymentLinks
    {
        return $this->client->paymentLinks;
    }

    public function quotes(): \Coinwaka\Quotes
    {
        return $this->client->quotes;
    }

    public function rates(): \Coinwaka\Rates
    {
        return $this->client->rates;
    }

    public function auth(): \Coinwaka\Auth
    {
        return $this->client->auth;
    }

    public function webhooks(): \Coinwaka\Webhooks
    {
        return $this->client->webhooks;
    }
}
