<?php

namespace App\Providers;

use App\repositories\crypto\CryptoRepository;
use App\repositories\crypto\CryptoRepositoryInterface;
use App\repositories\currency\CurrencyRepository;
use App\repositories\currency\CurrencyRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(CryptoRepositoryInterface::class, CryptoRepository::class);
        $this->app->bind(CurrencyRepositoryInterface::class, CurrencyRepository::class);
    }

    public function boot()
    {
        //
    }
}
