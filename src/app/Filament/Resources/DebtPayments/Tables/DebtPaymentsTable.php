<?php

namespace App\Filament\Resources\DebtPayments\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DebtPaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('debt.customer.name')
                    ->label('Pelanggan')
                    ->searchable(),

                TextColumn::make('debt.sale.invoice_number')
                    ->label('Invoice')
                    ->searchable(),

                TextColumn::make('user.name')
                    ->label('Petugas')
                    ->searchable(),

                TextColumn::make('payment_date')
                    ->label('Tanggal Bayar')
                    ->dateTime('d M Y H:i'),

                TextColumn::make('amount')
                    ->label('Nominal')
                    ->money('IDR'),

                TextColumn::make('payment_method')
                    ->label('Metode')
                    ->badge(),

                TextColumn::make('note')
                    ->label('Catatan')
                    ->limit(30),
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