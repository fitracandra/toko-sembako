<?php

namespace App\Filament\Resources\Purchases\Schemas;

use App\Models\Product;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PurchaseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('invoice_number')
                    ->label('No Invoice Restock')
                    ->placeholder('Contoh: RST-20260615190538-123')
                    ->default(fn () => 'RST-' . now()->format('YmdHis') . '-' . rand(100, 999))
                    ->helperText('Bisa pakai nomor otomatis atau diganti sesuai nomor nota dari PT/tempat beli.')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->columnSpanFull(),

                DatePicker::make('purchase_date')
                    ->label('Tanggal Restock')
                    ->default(now())
                    ->required()
                    ->columnSpanFull(),

                TextInput::make('supplier_name')
                    ->label('Nama PT / Tempat Beli')
                    ->placeholder('Contoh: PT Indo Grosir Makmur / Agen Beras Jaya')
                    ->helperText('Isi nama PT, toko grosir, agen, atau tempat membeli barang.')
                    ->maxLength(255)
                    ->columnSpanFull(),

                Repeater::make('items')
                    ->label('Daftar Barang')
                    ->helperText('Harga pack/dus otomatis mengikuti harga jual dasar dikurangi potongan satuan.')
                    ->schema([
                        Select::make('product_id')
                            ->label('Barang')
                            ->options(function () {
                                return Product::query()
                                    ->where('is_active', true)
                                    ->orderBy('name')
                                    ->pluck('name', 'id')
                                    ->toArray();
                            })
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('quantity')
                            ->label('Jumlah Restock')
                            ->helperText('Isi sesuai satuan dasar stok. Contoh: 2 dus mie isi 40 pcs = isi 80.')
                            ->numeric()
                            ->minValue(1)
                            ->default(1)
                            ->required(),

                        TextInput::make('purchase_price')
                            ->label('Harga Beli / Modal pcs')
                            ->helperText('Harga modal per satuan dasar.')
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        TextInput::make('profit_margin')
                            ->label('Keuntungan pcs')
                            ->helperText('Keuntungan untuk harga jual dasar pcs. Minimal Rp1, maksimal Rp5.000.')
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(1)
                            ->maxValue(5000)
                            ->default(500)
                            ->required(),
                    ])
                    ->columns(4)
                    ->defaultItems(1)
                    ->addActionLabel('+ Tambah Barang')
                    ->columnSpanFull()
                    ->required(),
            ])
            ->columns(2);
    }
}