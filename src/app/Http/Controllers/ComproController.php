<?php

namespace App\Http\Controllers;

use App\Services\HargaPanganService;

class ComproController extends Controller
{
    public function index(HargaPanganService $hargaPanganService)
    {
        $prices = $hargaPanganService->getPrices();

        return view('compro.index', compact('prices'));
    }
}