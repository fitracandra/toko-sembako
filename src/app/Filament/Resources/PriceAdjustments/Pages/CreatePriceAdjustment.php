<?php

namespace App\Filament\Resources\PriceAdjustments\Pages;

use App\Filament\Resources\PriceAdjustments\PriceAdjustmentResource;
use App\Models\Product;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreatePriceAdjustment extends CreateRecord
{
    protected static string $resource = PriceAdjustmentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $product = Product::find($data['product_id']);

        if (! $product) {
            throw ValidationException::withMessages([
                'product_id' => 'Barang tidak ditemukan.',
            ]);
        }

        $data['user_id'] = Auth::id();
        $data['old_selling_price'] = $product->selling_price ?? 0;
        $data['new_selling_price'] = (float) ($data['new_selling_price'] ?? 0);
        $data['adjusted_at'] = now();

        return $data;
    }

    protected function afterCreate(): void
    {
        DB::transaction(function () {
            $product = Product::with('units')
                ->lockForUpdate()
                ->find($this->record->product_id);

            if (! $product) {
                return;
            }

            $newBaseSellingPrice = (float) $this->record->new_selling_price;
            $purchasePrice = (float) ($product->purchase_price ?? 0);

            $product->update([
                'selling_price' => $newBaseSellingPrice,
            ]);

            $this->updateProductUnitPrices(
                product: $product,
                purchasePrice: $purchasePrice,
                baseSellingPrice: $newBaseSellingPrice
            );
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

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}