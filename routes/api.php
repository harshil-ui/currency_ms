<?php

use App\Http\Controllers\currency\CoinRateController;
use App\Http\Controllers\currency\CryptoController;
use Illuminate\Support\Facades\Route;

Route::get('get-crypto', [CryptoController::class, 'index'])->name('crypto.list');

Route::get('get-coin-rate', [CoinRateController::class, 'index'])->name('coinrate.list');