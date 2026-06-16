<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Debt;
use App\Models\DebtPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DebtPaymentController extends Controller
{
    public function index()
    {
        $debts = Debt::with(['customer', 'sale'])
            ->where('status', '!=', 'paid')
            ->orderByDesc('created_at')
            ->get();

        return view('kasir.debts.index', compact('debts'));
    }

    public function pay(Request $request, Debt $debt)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:cash,transfer,qris',
            'note' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $debt) {
            $debt = Debt::lockForUpdate()->findOrFail($debt->id);

            if ($debt->status === 'paid') {
                abort(400, 'Piutang sudah lunas.');
            }

            $amount = (float) $request->amount;

            if ($amount > $debt->remaining_debt) {
                return back()->withErrors([
                    'amount' => 'Nominal pembayaran melebihi sisa piutang.',
                ]);
            }

            DebtPayment::create([
                'debt_id' => $debt->id,
                'user_id' => Auth::id(),
                'payment_date' => now(),
                'amount' => $amount,
                'payment_method' => $request->payment_method,
                'note' => $request->note,
            ]);

            $newPaidDebt = $debt->paid_debt + $amount;
            $newRemainingDebt = max($debt->remaining_debt - $amount, 0);

            $status = $newRemainingDebt <= 0 ? 'paid' : 'partial';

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
        });

        return redirect()
            ->route('kasir.debts.index')
            ->with('success', 'Pembayaran piutang berhasil disimpan.');
    }
}