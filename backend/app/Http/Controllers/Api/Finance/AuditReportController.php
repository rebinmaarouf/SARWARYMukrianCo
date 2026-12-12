<?php

namespace App\Http\Controllers\Api\Finance;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AuditReportController extends Controller
{
    public function getAdvancedAudit(Request $request)
    {
        $fromDate = $request->input('from_date', Carbon::today()->startOfMonth()->toDateString());
        $toDate = $request->input('to_date', Carbon::today()->toDateString());
        
        $user = auth()->user();
        $isSuperAdmin = $user && ($user->hasRole('Super Admin') || $user->email === 'rebin.maaruf@gmail.com');

        // Zero-Trust Branch Isolation: Never rely on is_main; strictly enforce Super Admin or authorized branches
        if ($isSuperAdmin) {
            $branchId = $request->input('branch_id'); // null or 'all' for consolidated
        } else {
            $allowedBranchIds = $user
                ? $user->branches()->pluck('branches.id')->map(fn ($id) => (int) $id)->toArray()
                : [];
            if ($user?->branch_id && !in_array((int) $user->branch_id, $allowedBranchIds, true)) {
                $allowedBranchIds[] = (int) $user->branch_id;
            }

            $requested = $request->input('branch_id');
            if ($requested && $requested !== 'all' && in_array((int) $requested, $allowedBranchIds, true)) {
                $branchId = (int) $requested;
            } else {
                // Single-branch user (including Khanqa managers) is strictly locked to their branch
                $branchId = $user?->branch_id ?: ($allowedBranchIds[0] ?? -1);
            }
        }
        
        // Get authoritative live official market rate for USD across all branches
        $latestRate = \App\Services\ExchangeRateService::getUsdRate();

        // 1. Assets (Vaults, Clients/Receivables & IUAS Group 1)
        $assets = $this->getAggregatesByGroup('assets', $fromDate, $toDate, $branchId);

        // 2. Liabilities & Equity (Equity/Liabilities & IUAS Group 2)
        $liabilities = $this->getAggregatesByGroup('liabilities', $fromDate, $toDate, $branchId);

        // 3. Revenues (type = 'revenue' & IUAS Group 4)
        $revenues = $this->getAggregatesByGroup('revenues', $fromDate, $toDate, $branchId);

        // 4. Expenses (type = 'expense' & IUAS Group 3/5)
        $expenses = $this->getAggregatesByGroup('expenses', $fromDate, $toDate, $branchId);

        // 5. Detailed Vault Status (Filtering by branch if requested, including Global Vaults)
        $vaultQuery = DB::table('account_summaries')
            ->join('accounts', 'account_summaries.account_id', '=', 'accounts.id')
            ->join('currencies', 'account_summaries.currency_id', '=', 'currencies.id')
            ->whereNull('accounts.deleted_at')
            ->where('accounts.type', 'vault');

        if ($branchId && $branchId !== 'all') {
            $vaultQuery->where(function ($q) use ($branchId) {
                $q->where('accounts.branch_id', $branchId)
                  ->orWhere('accounts.is_global', true);
            });
        }

        $vaults = $vaultQuery->select(
                'accounts.name',
                'accounts.code',
                'currencies.code as currency_code',
                DB::raw('(total_debit - total_credit) as balance')
            )
            ->get();

        // 6. Vault Forensics (Flow of money: In/Out within the period)
        $forensicsQuery = DB::table('journal_entries')
            ->join('accounts', 'journal_entries.account_id', '=', 'accounts.id')
            ->join('currencies', 'journal_entries.currency_id', '=', 'currencies.id')
            ->whereNull('journal_entries.deleted_at')
            ->whereNull('accounts.deleted_at')
            ->where('accounts.type', 'vault')
            ->whereBetween('journal_entries.date', [$fromDate, $toDate]);

        if ($branchId && $branchId !== 'all') {
            $forensicsQuery->where(function ($q) use ($branchId) {
                $q->where('accounts.branch_id', $branchId)
                  ->orWhere('accounts.is_global', true);
            });
        }

        $vaultForensics = $forensicsQuery->select(
                'accounts.id as vault_id',
                'accounts.name as vault_name',
                'accounts.code as vault_code',
                'currencies.code as currency_code',
                DB::raw('SUM(debit) as total_in'),
                DB::raw('SUM(credit) as total_out'),
                DB::raw('SUM(debit - credit) as net_change')
            )
            ->groupBy('accounts.id', 'accounts.name', 'accounts.code', 'currencies.code')
            ->get();

        // 7. Vault Forensic Details (Raw list of entries that make up the In and Out totals)
        $forensicsDetailsQuery = DB::table('journal_entries')
            ->join('accounts', 'journal_entries.account_id', '=', 'accounts.id')
            ->join('currencies', 'journal_entries.currency_id', '=', 'currencies.id')
            ->leftJoin('users', 'journal_entries.user_id', '=', 'users.id')
            ->whereNull('journal_entries.deleted_at')
            ->whereNull('accounts.deleted_at')
            ->where('accounts.type', 'vault')
            ->whereBetween('journal_entries.date', [$fromDate, $toDate]);

        if ($branchId && $branchId !== 'all') {
            $forensicsDetailsQuery->where(function ($q) use ($branchId) {
                $q->where('accounts.branch_id', $branchId)
                  ->orWhere('accounts.is_global', true);
            });
        }

        $vaultDetails = $forensicsDetailsQuery->select(
                'journal_entries.id',
                'accounts.id as vault_id',
                'accounts.code as vault_code',
                'currencies.code as currency_code',
                'journal_entries.date',
                'journal_entries.debit as total_in',
                'journal_entries.credit as total_out',
                'journal_entries.description',
                'users.name as user_name',
                'journal_entries.created_at'
            )
            ->orderBy('journal_entries.created_at', 'desc')
            ->get();

        return response()->json([
            'period' => [
                'from' => $fromDate,
                'to' => $toDate
            ],
            'financials' => [
                'assets' => $assets,
                'liabilities' => $liabilities,
                'revenues' => $revenues,
                'expenses' => $expenses,
                'net_profit' => $revenues['total_iqd'] - $expenses['total_iqd']
            ],
            'vaults' => $vaults,
            'vault_forensics' => $vaultForensics,
            'vault_details' => $vaultDetails,
            'exchange_rate' => $latestRate
        ]);
    }

    private function getAggregatesByGroup(string $group, $from, $to, $branchId = null)
    {
        $accountQuery = Account::withoutGlobalScopes()->iuasGroup($group);

        if ($branchId && $branchId !== 'all') {
            $accountQuery->where('branch_id', $branchId);
        }

        $accounts = $accountQuery->get();

        $totalIQD = 0;
        $details = [];

        foreach ($accounts as $account) {
            // Balance Sheet groups (assets/liabilities): cumulative up to $to
            // P&L groups (revenues/expenses): period activity BETWEEN $from and $to
            $isPL = $account->isProfitAndLoss();

            $query = DB::table('journal_entries')
                ->where('account_id', $account->id)
                ->whereNull('deleted_at');

            if ($isPL) {
                $query->whereBetween('date', [$from, $to]);
            } else {
                $query->where('date', '<=', $to);
            }

            $entries = $query->select(
                    'currency_id', 
                    DB::raw('SUM(debit) as total_debit'), 
                    DB::raw('SUM(credit) as total_credit'),
                    DB::raw('SUM(base_amount) as total_base')
                 )
                ->groupBy('currency_id')
                ->get();

            $accountTotalIQD = 0;
            $currencyBalances = [];
            foreach ($entries as $e) {
                $currencyModel = Currency::find($e->currency_id);
                $rate = $currencyModel ? $currencyModel->current_rate : 1.0;
                $currencyCode = $currencyModel ? $currencyModel->code : '???';

                // Standard IUAS Balance Calculation based on authoritative account type
                if ($account->isDebitNormal()) {
                    $balance = $e->total_debit - $e->total_credit;
                    $balance_iqd = $isPL ? (float)$e->total_base : ($balance * $rate);
                } else {
                    $balance = $e->total_credit - $e->total_debit;
                    $balance_iqd = $isPL ? -(float)$e->total_base : ($balance * $rate);
                }
                
                if ($balance != 0 || $balance_iqd != 0) {
                    $accountTotalIQD += $balance_iqd;
                    $implicitRate = ($balance != 0) ? abs($balance_iqd / $balance) : $rate;
                    $currencyBalances[] = [
                        'currency_code' => $currencyCode,
                        'balance' => (float)$balance,
                        'rate' => (float)$implicitRate,
                        'balance_iqd' => (float)$balance_iqd
                    ];
                }
            }

            if ($accountTotalIQD != 0) {
                $accountEntries = DB::table('journal_entries')
                    ->join('currencies', 'journal_entries.currency_id', '=', 'currencies.id')
                    ->leftJoin('users', 'journal_entries.user_id', '=', 'users.id')
                    ->where('journal_entries.account_id', $account->id)
                    ->whereNull('journal_entries.deleted_at')
                    ->where(function($q) use ($isPL, $from, $to) {
                        if ($isPL) {
                            $q->whereBetween('journal_entries.date', [$from, $to]);
                        } else {
                            $q->where('journal_entries.date', '<=', $to);
                        }
                    })
                    ->select(
                        'journal_entries.id',
                        'journal_entries.date',
                        'journal_entries.debit',
                        'journal_entries.credit',
                        'journal_entries.description',
                        'currencies.code as currency_code',
                        'users.name as user_name'
                    )
                    ->orderBy('journal_entries.date', 'desc')
                    ->orderBy('journal_entries.created_at', 'desc')
                    ->take(50)
                    ->get();

                $details[] = [
                    'name' => $account->name,
                    'code' => $account->code,
                    'type' => $account->type,
                    'balance_iqd' => $accountTotalIQD,
                    'currency_balances' => $currencyBalances,
                    'entries' => $accountEntries
                ];
                $totalIQD += $accountTotalIQD;
            }
        }

        return [
            'total_iqd' => $totalIQD,
            'accounts' => $details
        ];
    }

    public function verifyIntegrity()
    {
        $user = auth()->user();
        $isSuperAdmin = false;
        
        try {
            $isSuperAdmin = $user->hasRole('Super Admin');
        } catch (\Throwable $e) {}

        $hasPermission = false;
        try {
            $hasPermission = $user->hasPermissionTo('verify_database_integrity');
        } catch (\Throwable $e) {}

        if (!$isSuperAdmin && !$hasPermission && $user->email !== 'rebin.maaruf@gmail.com') {
            return response()->json([
                'message' => 'مۆڵەتی پێویستت نییە بۆ پشکنینی داتابەیس'
            ], 403);
        }

        $result = \App\Services\IntegrityService::verifyChain();
        return response()->json($result);
    }
}
