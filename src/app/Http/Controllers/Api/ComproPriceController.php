<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\HargaPanganService;

class ComproPriceController extends Controller
{
    public function index(HargaPanganService $hargaPanganService)
    {
        return response()->json([
            'updated_at' => now()->format('d/m/Y H:i:s'),
            'location' => env('HARGA_PANGAN_KABUPATEN', 'Kabupaten Tangerang') . ', ' . env('HARGA_PANGAN_PROVINSI', 'Banten'),
            'prices' => $hargaPanganService->getPrices(),
        ]);
    }
}