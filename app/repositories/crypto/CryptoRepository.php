<?php

namespace App\repositories\crypto;

use App\Models\PaymentMethods;

class CryptoRepository implements CryptoRepositoryInterface
{
    public function get()
    {
        return PaymentMethods::where('parent_id', '1')->get();
    }
}
