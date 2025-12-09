<?php

namespace App\Http\Controllers\currency;

use App\Http\Controllers\Controller;
use App\repositories\currency\CurrencyRepositoryInterface;

class CoinRateController extends Controller
{
    public function __construct(public CurrencyRepositoryInterface $currency) {}

    public function index()
    {
        return $this->currency->get();
    }
}
