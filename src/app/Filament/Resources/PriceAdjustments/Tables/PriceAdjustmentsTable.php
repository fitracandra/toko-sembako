<?php

namespace App\Filament\Resources\PriceAdjustments\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PriceAdjustmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('product.name')
                    ->label('Barang')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('old_selling_price')
                    ->label('Harga Lama')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('new_selling_price')
                    ->label('Harga Baru')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('reason')
                    ->label('Alasan')
                    ->wrap()
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('user.name')
                    ->label('Admin')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('adjusted_at')
                    ->label('Tanggal Ubah')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('adjusted_at', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                //
            ]);
    }
}