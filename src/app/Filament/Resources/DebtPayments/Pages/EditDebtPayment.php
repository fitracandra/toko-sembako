<?php

namespace App\Filament\Resources\DebtPayments\Pages;

use App\Filament\Resources\DebtPayments\DebtPaymentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDebtPayment extends EditRecord
{
    protected static string $resource = DebtPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
