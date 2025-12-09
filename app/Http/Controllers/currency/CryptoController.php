<?php

namespace App\Http\Controllers\currency;

use App\Http\Controllers\Controller;
use App\repositories\crypto\CryptoRepositoryInterface;
use Illuminate\Http\Request;

class CryptoController extends Controller
{
    public function __construct(public CryptoRepositoryInterface $crypto) {}

    public function index()
    {
        return $this->crypto->get();
    }
}
