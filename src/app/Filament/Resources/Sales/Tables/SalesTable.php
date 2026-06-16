<?php

namespace App\Filament\Resources\Sales\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SalesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('invoice_number')
                    ->label('No Invoice')
                    ->searchable(),

                TextColumn::make('user.name')
                    ->label('Kasir')
                    ->searchable(),

                TextColumn::make('customer.name')
                    ->label('Pelanggan')
                    ->placeholder('Umum')
                    ->searchable(),

                TextColumn::make('sale_date')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i'),

                TextColumn::make('grand_total')
                    ->label('Total')
                    ->money('IDR'),

                TextColumn::make('paid_amount')
                    ->label('Dibayar')
                    ->money('IDR'),

                TextColumn::make('change_amount')
                    ->label('Kembalian')
                    ->money('IDR'),

                TextColumn::make('payment_method')
                    ->label('Metode')
                    ->badge(),

                TextColumn::make('payment_status')
                    ->label('Status')
                    ->badge(),
            ])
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