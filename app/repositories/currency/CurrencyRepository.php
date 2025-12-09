<?php

namespace App\repositories\currency;

use App\Models\CoinRate;

class CurrencyRepository implements CurrencyRepositoryInterface
{
    public function get()
    {
        return CoinRate::select('usd_rate')->where('currency_symbol', 'BTC')->first();
    }
}
