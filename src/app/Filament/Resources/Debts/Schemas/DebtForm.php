<?php

namespace App\Filament\Resources\Debts\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DebtForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('sale_id')
                    ->required()
                    ->numeric(),
                TextInput::make('customer_id')
                    ->required()
                    ->numeric(),
                TextInput::make('total_debt')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('paid_debt')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('remaining_debt')
                    ->required()
                    ->numeric()
                    ->default(0),
                DatePicker::make('due_date'),
                TextInput::make('status')
                    ->required()
                    ->default('unpaid'),
            ]);
    }
}
