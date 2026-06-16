<?php

namespace App\Filament\Resources\DebtPayments\Pages;

use App\Filament\Resources\DebtPayments\DebtPaymentResource;
use App\Models\Debt;
use App\Models\DebtPayment;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CreateDebtPayment extends CreateRecord
{
    protected static string $resource = DebtPaymentResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            $debt = Debt::lockForUpdate()->findOrFail($data['debt_id']);

            $amount = (float) $data['amount'];

            if ($debt->status === 'paid') {
                Notification::make()
                    ->title('Piutang ini sudah lunas.')
                    ->danger()
                    ->send();

                $this->halt();
            }

            if ($amount > $debt->remaining_debt) {
                Notification::make()
                    ->title('Nominal pembayaran melebihi sisa piutang.')
                    ->body('Sisa piutang hanya Rp ' . number_format($debt->remaining_debt, 0, ',', '.'))
                    ->danger()
                    ->send();

                $this->halt();
            }

            $payment = DebtPayment::create([
                'debt_id' => $debt->id,
                'user_id' => Auth::id(),
                'payment_date' => now(),
                'amount' => $amount,
                'payment_method' => $data['payment_method'],
                'note' => $data['note'] ?? null,
            ]);

            $newPaidDebt = $debt->paid_debt + $amount;
            $newRemainingDebt = max($debt->remaining_debt - $amount, 0);

            $status = 'partial';

            if ($newRemainingDebt <= 0) {
                $status = 'paid';
            }

            $debt->update([
                'paid_debt' => $newPaidDebt,
                'remaining_debt' => $newRemainingDebt,
                'status' => $status,
            ]);

            if ($debt->sale) {
                $debt->sale->update([
                    'paid_amount' => $debt->sale->paid_amount + $amount,
                    'payment_status' => $status === 'paid' ? 'paid' : 'partial',
                ]);
            }

            return $payment;
        });
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}