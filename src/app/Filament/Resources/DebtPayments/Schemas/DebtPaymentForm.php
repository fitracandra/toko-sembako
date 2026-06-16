<?php

namespace App\Filament\Resources\DebtPayments\Schemas;

use App\Models\Debt;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DebtPaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('debt_id')
                    ->label('Pilih Piutang')
                    ->options(fn () => Debt::query()
                        ->with('customer')
                        ->where('status', '!=', 'paid')
                        ->orderByDesc('created_at')
                        ->get()
                        ->mapWithKeys(function ($debt) {
                            $customerName = $debt->customer?->name ?? 'Tanpa Nama';
                            $remaining = number_format($debt->remaining_debt, 0, ',', '.');

                            return [
                                $debt->id => "{$customerName} - Sisa Rp {$remaining}",
                            ];
                        }))
                    ->searchable()
                    ->required(),

                TextInput::make('amount')
                    ->label('Nominal Pembayaran')
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(1)
                    ->required(),

                Select::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->options([
                        'cash' => 'Cash',
                        'transfer' => 'Transfer',
                        'qris' => 'QRIS',
                    ])
                    ->default('cash')
                    ->required(),

                Textarea::make('note')
                    ->label('Catatan')
                    ->placeholder('Opsional')
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }
}