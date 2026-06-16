<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductUnitSeeder extends Seeder
{
    public function run(): void
    {
        Product::query()
            ->with('units')
            ->get()
            ->each(function (Product $product) {
                if ($product->units()->exists()) {
                    return;
                }

                $product->units()->create([
                    'name' => $product->unit ?: 'pcs',
                    'conversion_qty' => 1,
                    'selling_price' => $product->selling_price,
                    'is_default' => true,
                    'is_active' => true,
                ]);
            });
    }
}