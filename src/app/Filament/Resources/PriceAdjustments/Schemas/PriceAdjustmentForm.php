<?php

namespace App\Filament\Resources\PriceAdjustments\Schemas;

use App\Models\Product;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PriceAdjustmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->label('Barang')
                    ->options(function () {
                        return Product::query()
                            ->where('is_active', true)
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->toArray();
                    })
                    ->helperText('Pilih barang yang ingin diubah harga jualnya.')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('new_selling_price')
                    ->label('Harga Jual Dasar Baru')
                    ->helperText('Isi harga jual satuan dasar baru. Contoh: Indomie pcs dari 3500 menjadi 3800.')
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(1)
                    ->required(),

                Textarea::make('reason')
                    ->label('Alasan Perubahan')
                    ->placeholder('Contoh: Harga pasar naik / harga toko sekitar sudah naik')
                    ->rows(3)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}