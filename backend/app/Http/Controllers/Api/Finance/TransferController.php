<?php

namespace App\Http\Controllers\Api\Finance;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use App\Models\JournalEntry;
use App\Services\JournalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransferController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Transfer::with([
            'fromAccount' => function($q) { $q->withoutGlobalScopes()->with('branch'); },
            'toAccount' => function($q) { $q->withoutGlobalScopes()->with('branch'); },
            'currency',
            'reversedByUser'
        ]);

        // If user belongs to a branch, only show transfers involving their branch
        if ($user->branch_id) {
            $query->where(function($q) use ($user) {
                $q->whereHas('fromAccount', function($sq) use ($user) {
                    $sq->withoutGlobalScopes()->where('branch_id', $user->branch_id);
                })
                ->orWhereHas('toAccount', function($sq) use ($user) {
                    $sq->withoutGlobalScopes()->where('branch_id', $user->branch_id);
                });
            });
        }

        return $query->latest()->paginate(50);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'from_account_id' => 'required|exists:accounts,id',
            'to_account_id' => 'required|exists:accounts,id|different:from_account_id',
            'currency_id' => 'required|exists:currencies,id',
            'amount' => 'required|numeric|min:0.01',
            'commission_amount' => 'nullable|numeric|min:0',
            'commission_currency_id' => 'nullable|exists:currencies,id',
            'commission_amount_2' => 'nullable|numeric|min:0',
            'commission_currency_2_id' => 'nullable|exists:currencies,id',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated, $request) {
            $commissionAmount = $request->input('commission_amount', 0) ?: 0;
            $commissionCurrencyId = $request->input('commission_currency_id', $validated['currency_id']);
            
            $commissionAmount2 = $request->input('commission_amount_2', 0) ?: 0;
            $commissionCurrency2Id = $request->input('commission_currency_2_id', $validated['currency_id']);
            
            // Commission Revenue Account (IUAS 401 preferred, strictly revenue type) scoped to active branch
            $userBranchId = auth()->user()?->branch_id ?? 1;
            $commissionAccount = \App\Models\Account::withoutGlobalScopes()
                ->where('branch_id', $userBranchId)
                ->iuasGroup('revenues')
                ->orderByRaw("CASE WHEN code = '401' THEN 0 ELSE 1 END")
                ->first();
            $commissionAccountId = $commissionAccount ? $commissionAccount->id : 7; 

            // Fetch accounts without global scopes to ensure we can read names across branches
            $fromAccount = \App\Models\Account::withoutGlobalScopes()->findOrFail($validated['from_account_id']);
            $toAccount = \App\Models\Account::withoutGlobalScopes()->findOrFail($validated['to_account_id']);

            // 1. Record the Transfer object
            $transfer = Transfer::create([
                'from_account_id' => $validated['from_account_id'],
                'to_account_id' => $validated['to_account_id'],
                'currency_id' => $validated['currency_id'],
                'amount' => $validated['amount'],
                'commission_amount' => $commissionAmount,
                'commission_currency_id' => $commissionCurrencyId,
                'commission_amount_2' => $commissionAmount2,
                'commission_currency_2_id' => $commissionCurrency2Id,
                'commission_account_id' => $commissionAccountId,
                'notes' => $validated['notes'] ?? null,
                'user_id' => $request->user()->id,
            ]);

            // 2. Journal Entry - FROM Account (Credit)
            JournalService::record(
                $transfer,
                (int) $validated['from_account_id'],
                (int) $validated['currency_id'],
                0.0,
                (float) $validated['amount'],
                'حەواڵە بۆ: ' . $toAccount->name . ($validated['notes'] ? ' - ' . $validated['notes'] : ''),
                now()->format('Y-m-d')
            );

            // 3. Journal Entry - TO Account (Debit)
            JournalService::record(
                $transfer,
                (int) $validated['to_account_id'],
                (int) $validated['currency_id'],
                (float) $validated['amount'],
                0.0,
                'حەواڵە لە: ' . $fromAccount->name . ($validated['notes'] ? ' - ' . $validated['notes'] : ''),
                now()->format('Y-m-d')
            );

            // 4. Handle Commission Journal Entries
            // Usually commissions are in the same currency, but we record them strictly
            
            if ($commissionAmount > 0) {
                // Debit Commission 1 from Sender (Increase asset or customer debt)
                JournalService::record(
                    $transfer,
                    (int) $validated['from_account_id'],
                    (int) $commissionCurrencyId,
                    (float) $commissionAmount, // DEBIT
                    0.0,                       // CREDIT
                    'عمولەی وەرگیراو - حەواڵەی #' . $transfer->id,
                    now()->format('Y-m-d')
                );
            }
            
            if ($commissionAmount2 > 0) {
                // Credit Commission 2 to Receiver (Increase our debt to agent)
                JournalService::record(
                    $transfer,
                    (int) $validated['to_account_id'],
                    (int) $commissionCurrency2Id,
                    0.0,                        // DEBIT
                    (float) $commissionAmount2, // CREDIT
                    'عمولەی دراو (بڕاو) - حەواڵەی #' . $transfer->id,
                    now()->format('Y-m-d')
                );
            }

            // Calculate Net Commission to go to Revenue Account
            // Assuming same currency for commission 1 and 2 in Hawaei
            $netCommission = (float)$commissionAmount - (float)$commissionAmount2;
            
            if ($netCommission != 0) {
                $debit = $netCommission < 0 ? abs($netCommission) : 0.0;
                $credit = $netCommission > 0 ? $netCommission : 0.0;
                
                JournalService::record(
                    $transfer,
                    (int) $commissionAccountId,
                    (int) $commissionCurrencyId, // Default to comm 1 currency
                    $debit,                      // DEBIT
                    $credit,                     // CREDIT
                    'قازانجی سافی حەواڵەی #' . $transfer->id,
                    now()->format('Y-m-d')
                );
            }

            return response()->json([
                'message' => 'حەواڵەکە بە سەرکەوتوویی ئەنجامدرا',
                'transfer' => $transfer->load([
                    'fromAccount' => function($q) { $q->withoutGlobalScopes()->with('branch'); },
                    'toAccount' => function($q) { $q->withoutGlobalScopes()->with('branch'); },
                    'currency'
                ])
            ]);
        });
    }

    /**
     * IUAS-compliant Reversal Entry (قەیدی پێچەوانە) for a Transfer.
     */
    public function reverse(Request $request, Transfer $transfer)
    {
        if ($transfer->reversed_at || $transfer->voided_at) {
            return response()->json(['message' => 'ئەم حەواڵەیە پێشتر پێچەوانە کراوەتەوە (پووچەڵکراوە).'], 422);
        }

        $validated = $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);
        $reason = trim((string) ($validated['reason'] ?? '')) ?: 'هەڵەی تۆمارکردن / گۆڕینی دراو';

        return DB::transaction(function () use ($transfer, $reason) {
            JournalService::reverseModel($transfer, "گواستنەوەی #TR-{$transfer->id}", $reason);

            $transfer->update([
                'reversed_at' => now(),
                'reversed_by' => auth()->id(),
                'reversal_reason' => $reason,
            ]);

            return response()->json([
                'message' => 'قەیدی پێچەوانە بۆ حەواڵەکە بە سەرکەوتوویی تۆمارکرا.',
                'transfer' => $transfer->fresh([
                    'fromAccount' => function($q) { $q->withoutGlobalScopes()->with('branch'); },
                    'toAccount' => function($q) { $q->withoutGlobalScopes()->with('branch'); },
                    'currency',
                    'reversedByUser',
                ]),
            ]);
        });
    }

    public function destroy(Transfer $transfer)
    {
        $user = auth()->user();
        if (!$user || ($user->email !== 'rebin.maaruf@gmail.com' && !$user->hasRole('Super Admin') && !$user->can('delete_records'))) {
            abort(403, 'دەسەڵاتی سڕینەوەی حەواڵەت نییە!');
        }

        if ($transfer->voided_at) {
            return response()->json(['message' => 'ئەم حەواڵەیە پێشتر پوچەڵ کراوەتەوە'], 422);
        }

        return DB::transaction(function () use ($transfer) {
            $user = auth()->user();

            // 1. Mark as Voided
            $transfer->update([
                'voided_at' => now(),
                'voided_by' => $user->id
            ]);

            // 2. Delete associated Journal Entries (This triggers balance recalculation)
            JournalEntry::where('entryable_id', $transfer->id)
                ->where('entryable_type', Transfer::class)
                ->delete();

            // 3. Soft Delete the Transfer itself
            $transfer->delete();

            return response()->json(['message' => 'حەواڵەکە بە سەرکەوتوویی پوچەڵ کرایەوە و باڵانسەکان ڕاستکرانەوە']);
        });
    }
}
