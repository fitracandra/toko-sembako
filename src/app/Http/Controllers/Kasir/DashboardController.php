<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Debt;
use App\Models\Product;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $todaySales = Sale::whereDate('created_at', today())->sum('grand_total');
        $productCount = Product::count();
        $lowStockCount = Product::whereColumn('current_stock', '<=', 'minimum_stock')->count();
        $debtTotal = Debt::where('status', '!=', 'paid')->sum('remaining_debt');

        return view('kasir.dashboard', compact(
            'todaySales',
            'productCount',
            'lowStockCount',
            'debtTotal'
        ));
    }
}