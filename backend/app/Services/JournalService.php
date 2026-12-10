<?php

namespace App\Services;

use App\Models\JournalEntry;
use App\Models\Currency;
use App\Models\ExchangeRate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class JournalService
{
    /**
     * Record a journal entry and return it.
     */
    public static function record(
        Model $entryable,
        int $accountId,
        int $currencyId,
        float $debit = 0,
        float $credit = 0,
        ?string $description = null,
        ?string $date = null,
        ?float $rate = null,
        ?int $branchId = null
    ): JournalEntry {
        $date = $date ?? now()->format('Y-m-d');
        
        // Check balance for Vault accounts
        $account = \App\Models\Account::find($accountId);
        if ($account && $account->type === 'vault') {
            $currentBalance = $account->getBalance($currencyId);
            // Vault is an Asset: Debit increases (+), Credit decreases (-)
            $newBalance = $currentBalance + $debit - $credit;
            if ($newBalance < 0) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'balance' => ['باڵانسی سندوقەکە بەشی ئەم مامەڵەیە ناکات! باڵانسی ئێستا: ' . number_format($currentBalance, 2)]
                ]);
            }
        }

        // 1. Determine the rate
        if ($rate === null) {
            $currency = Currency::find($currencyId);
            if ($currency && $currency->is_base) {
                $rate = 1.0;
            } elseif ($currency) {
                $rate = ExchangeRateService::getRateForCurrency($currency, $date);
            } else {
                $rate = 1.0;
            }
        }

        // 2. Calculate base amount
        $signedBaseAmount = ($debit - $credit) * $rate;

        // 3. Determine Branch
        if (!$branchId) {
            $branchId = auth()->user()?->branch_id ?? \App\Models\Account::find($accountId)?->branch_id ?? 1;
        }

        return JournalEntry::create([
            'account_id' => $accountId,
            'currency_id' => $currencyId,
            'debit' => $debit,
            'credit' => $credit,
            'base_amount' => $signedBaseAmount,
            'rate_at_time' => $rate,
            'entryable_id' => $entryable->id,
            'entryable_type' => get_class($entryable),
            'user_id' => auth()->id() ?? 1,
            'branch_id' => $branchId,
            'date' => $date,
            'description' => $description
        ]);
    }

    /**
     * IUAS-Compliant Reversal Engine (قەیدی پێچەوانە بەپێی سیستەمی موەحەدی عێراقی).
     * Never deletes immutable ledger history: posts exact 1:1 contra legs (Debit <-> Credit)
     * at the original historical FX rate so both currency balances & base IQD cancel to 0.0000.
     */
    public static function reverseModel(Model $entryable, string $referenceLabel, string $reason): int
    {
        $originals = JournalEntry::withoutGlobalScopes()
            ->whereNull('deleted_at')
            ->where('entryable_type', get_class($entryable))
            ->where('entryable_id', $entryable->id)
            ->orderBy('id')
            ->get();

        if ($originals->isEmpty()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'reversal' => ['هیچ قەیدێکی ژمێریاری بۆ پێچەوانەکردنەوە نەدۆزرایەوە.']
            ]);
        }

        $today = now()->format('Y-m-d');
        $userId = auth()->id() ?? 1;
        $created = 0;

        foreach ($originals as $orig) {
            $contraDebit = (float) $orig->credit;
            $contraCredit = (float) $orig->debit;

            // Vault integrity guard: prevent reversing cash inflows that were already paid out
            $account = \App\Models\Account::withoutGlobalScopes()->find($orig->account_id);
            if ($account && $account->type === 'vault' && $contraCredit > 0) {
                $currentBalance = $account->getBalance($orig->currency_id);
                if (($currentBalance + $contraDebit - $contraCredit) < -0.0001) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'balance' => ['ناتوانرێت پێچەوانە بکرێتەوە چونکە باڵانسی سندوق (' . $account->name . ') بەشی ناکات! باڵانسی ئێستا: ' . number_format($currentBalance, 2)]
                    ]);
                }
            }

            $rate = (float) ($orig->rate_at_time ?: 1.0);
            $signedBaseAmount = ($contraDebit - $contraCredit) * $rate;

            JournalEntry::create([
                'account_id' => $orig->account_id,
                'currency_id' => $orig->currency_id,
                'debit' => $contraDebit,
                'credit' => $contraCredit,
                'base_amount' => $signedBaseAmount,
                'rate_at_time' => $rate,
                'entryable_id' => $entryable->id,
                'entryable_type' => get_class($entryable),
                'user_id' => $userId,
                'branch_id' => $orig->branch_id,
                'date' => $today,
                'description' => "قەیدی پێچەوانە (IUAS Reversal) بۆ {$referenceLabel} — {$reason}",
            ]);

            $created++;
        }

        \App\Models\ActivityLog::create([
            'user_id' => $userId,
            'action' => 'iuas_reversal',
            'model_type' => get_class($entryable),
            'model_id' => $entryable->id,
            'before' => ['reference' => $referenceLabel, 'legs' => $originals->count()],
            'after' => ['reversed_at' => now()->toDateTimeString(), 'reason' => $reason, 'contra_legs' => $created],
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
        ]);

        return $created;
    }
}
