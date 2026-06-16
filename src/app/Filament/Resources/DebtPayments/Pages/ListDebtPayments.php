<?php

namespace App\Filament\Resources\DebtPayments\Pages;

use App\Filament\Resources\DebtPayments\DebtPaymentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDebtPayments extends ListRecords
{
    protected static string $resource = DebtPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Pembayaran'),
        ];
    }
}