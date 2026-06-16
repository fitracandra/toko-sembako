<?php

namespace App\Filament\Resources\Purchases\Pages;

use App\Filament\Resources\Purchases\PurchaseResource;
use App\Models\Product;
use App\Models\StockMovement;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CreatePurchase extends CreateRecord
{
    protected static string $resource = PurchaseResource::class;

    protected array $restockItems = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->restockItems = $data['items'] ?? [];

        unset($data['items']);

        $totalAmount = 0;

        foreach ($this->restockItems as $item) {
            $quantity = (int) ($item['quantity'] ?? 0);
            $purchasePrice = (float) ($item['purchase_price'] ?? 0);

            $totalAmount += $quantity * $purchasePrice;
        }

        $data['invoice_number'] = $data['invoice_number'] ?: 'RST-' . now()->format('YmdHis') . '-' . rand(100, 999);
        $data['user_id'] = Auth::id();
        $data['supplier_id'] = null;
        $data['supplier_name'] = $data['supplier_name'] ?? null;
        $data['total_amount'] = $totalAmount;
        $data['notes'] = 'Restock barang dari admin';

        return $data;
    }

    protected function afterCreate(): void
    {
        DB::transaction(function () {
            foreach ($this->restockItems as $item) {
                $product = Product::with('units')
                    ->lockForUpdate()
                    ->find($item['product_id']);

                if (! $product) {
                    continue;
                }

                $quantity = (int) ($item['quantity'] ?? 0);
                $purchasePrice = (float) ($item['purchase_price'] ?? 0);
                $profitMargin = (float) ($item['profit_margin'] ?? 0);

                if ($quantity <= 0) {
                    continue;
                }

                $profitMargin = $this->normalizeProfitMargin($profitMargin);

                $baseSellingPrice = $purchasePrice + $profitMargin;
                $subtotal = $quantity * $purchasePrice;

                $this->record->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'purchase_price' => $purchasePrice,
                    'profit_margin' => $profitMargin,
                    'selling_price' => $baseSellingPrice,
                    'subtotal' => $subtotal,
                ]);

                $product->increment('current_stock', $quantity);

                $product->update([
                    'purchase_price' => $purchasePrice,
                    'selling_price' => $baseSellingPrice,
                ]);

                $this->updateProductUnitPrices($product, $purchasePrice, $baseSellingPrice);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'type' => 'in',
                    'quantity' => $quantity,
                    'source' => 'restock',
                    'invoice_number' => $this->record->invoice_number,
                    'source_name' => $this->record->supplier_name ?: 'Tanpa nama tempat beli',
                    'description' => 'Restock barang',
                ]);
            }
        });
    }

    private function updateProductUnitPrices(Product $product, float $purchasePrice, float $baseSellingPrice): void
    {
        $product->load('units');

        if ($product->units->isEmpty()) {
            $sellingPrice = $baseSellingPrice;
            $profitAfterDiscount = max($sellingPrice - $purchasePrice, 0);

            $product->units()->create([
                'name' => $product->unit ?: 'pcs',
                'conversion_qty' => 1,
                'selling_price' => $sellingPrice,
                'profit_margin' => 0,
                'discount_amount' => 0,
                'profit_after_discount' => $profitAfterDiscount,
                'is_default' => true,
                'is_active' => true,
            ]);

            return;
        }

        foreach ($product->units as $unit) {
            $conversionQty = (int) $unit->conversion_qty;

            if ($conversionQty <= 0) {
                $conversionQty = 1;
            }

            $discountAmount = (float) ($unit->discount_amount ?? 0);

            $rawSellingPrice = $baseSellingPrice * $conversionQty;
            $finalSellingPrice = max($rawSellingPrice - $discountAmount, 0);

            $totalModal = $purchasePrice * $conversionQty;
            $profitAfterDiscount = max($finalSellingPrice - $totalModal, 0);

            $unit->update([
                'selling_price' => $finalSellingPrice,
                'profit_after_discount' => $profitAfterDiscount,
            ]);
        }
    }

    private function normalizeProfitMargin(float $profitMargin): float
    {
        if ($profitMargin < 1) {
            return 1;
        }

        if ($profitMargin > 5000) {
            return 5000;
        }

        return $profitMargin;
    }
}