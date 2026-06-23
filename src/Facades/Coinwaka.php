<?php

declare(strict_types=1);

namespace Coinwaka\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Coinwaka\PaymentIntents paymentIntents()
 * @method static \Coinwaka\PaymentLinks paymentLinks()
 * @method static \Coinwaka\Quotes quotes()
 * @method static \Coinwaka\Rates rates()
 * @method static \Coinwaka\Auth auth()
 * @method static \Coinwaka\Webhooks webhooks()
 * @method static \Coinwaka\Coinwaka client()
 *
 * @see \Coinwaka\Laravel\CoinwakaManager
 */
class Coinwaka extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'coinwaka';
    }
}
