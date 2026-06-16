<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('Kategori Barang')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('product_code')
                    ->label('Kode Barang')
                    ->placeholder('Contoh: BRG001')
                    ->default(fn () => 'BRG-' . now()->format('YmdHis'))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                TextInput::make('barcode')
                    ->label('Barcode')
                    ->placeholder('Opsional')
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                TextInput::make('name')
                    ->label('Nama Barang')
                    ->placeholder('Contoh: Mie Instan Goreng')
                    ->required()
                    ->maxLength(255),

                Select::make('unit')
                    ->label('Satuan Dasar Stok')
                    ->helperText('Pilih satuan terkecil untuk stok. Contoh: mie instan pakai pcs.')
                    ->options([
                        'pcs' => 'Pcs',
                        'kg' => 'Kg',
                        'liter' => 'Liter',
                        'dus' => 'Dus',
                        'pack' => 'Pack',
                        'renteng' => 'Renteng',
                        'karung' => 'Karung',
                        'botol' => 'Botol',
                        'sachet' => 'Sachet',
                    ])
                    ->default('pcs')
                    ->required(),

                TextInput::make('purchase_price')
                    ->label('Harga Modal Satuan Dasar')
                    ->helperText('Harga modal terakhir. Akan diperbarui otomatis saat restock.')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0)
                    ->minValue(0)
                    ->required(),

                TextInput::make('selling_price')
                    ->label('Harga Jual Dasar')
                    ->helperText('Harga jual satuan dasar. Akan diperbarui otomatis saat restock.')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0)
                    ->minValue(0)
                    ->required(),

                TextInput::make('current_stock')
                    ->label('Stok Saat Ini')
                    ->helperText('Isi stok dalam satuan dasar. Contoh: 2 dus mie isi 40 pcs = isi 80 pcs.')
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->required(),

                TextInput::make('minimum_stock')
                    ->label('Stok Minimum')
                    ->helperText('Sistem akan menandai barang jika stok sudah sama atau kurang dari batas ini.')
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->required(),

                Toggle::make('is_active')
                    ->label('Barang Aktif')
                    ->default(true)
                    ->required(),

                Repeater::make('units')
                    ->label('Satuan Jual')
                    ->relationship('units')
                    ->helperText('Harga jual otomatis dihitung saat restock: harga jual dasar × isi satuan - potongan.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Satuan')
                            ->placeholder('Contoh: pcs / pack / dus')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('conversion_qty')
                            ->label('Isi per Satuan')
                            ->helperText('Contoh: pcs = 1, pack = 5, dus = 40.')
                            ->numeric()
                            ->minValue(1)
                            ->default(1)
                            ->required(),

                        TextInput::make('discount_amount')
                            ->label('Potongan Satuan')
                            ->helperText('Contoh: pcs 0, pack 1500, dus 15000.')
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        TextInput::make('selling_price')
                            ->label('Harga Jual Final')
                            ->helperText('Otomatis berubah setelah restock.')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0)
                            ->minValue(0)
                            ->disabled()
                            ->dehydrated(),

                        TextInput::make('profit_after_discount')
                            ->label('Keuntungan Setelah Potong')
                            ->helperText('Otomatis dihitung setelah restock.')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0)
                            ->minValue(0)
                            ->disabled()
                            ->dehydrated(),

                        Toggle::make('is_default')
                            ->label('Satuan Utama')
                            ->helperText('Aktifkan untuk satuan dasar seperti pcs.')
                            ->default(false),

                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->defaultItems(1)
                    ->addActionLabel('+ Tambah Satuan Jual'),
            ])
            ->columns(2);
    }
}