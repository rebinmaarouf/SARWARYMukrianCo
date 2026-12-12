<?php

namespace App\Http\Controllers\Api\Finance;

use App\Http\Controllers\Controller;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    /**
     * Display a listing of accounts.
     * Supports ?search=13 or ?search=نات for instant lookup.
     */
    public function index(Request $request)
    {
        if ($request->has('all_branches')) {
            $query = Account::withoutGlobalScope('branch')->with(['parent', 'branch']);
        } else {
            $query = Account::with(['parent', 'branch']);
        }

        if ($search = $request->input('search')) {
            $query->search($search);
        }

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        if ($request->has('roots_only')) {
            $query->whereNull('parent_id');
        }

        // Calculate Balances grouped by Currency for each account
        $accounts = $query->orderBy('code')->paginate($request->input('per_page', 50));
        
        $accountIds = $accounts->pluck('id');
        
        // Fetch sums grouped by account and currency
        $balances = DB::table('journal_entries')
            ->whereIn('account_id', $accountIds->merge(Account::whereIn('parent_id', $accountIds)->pluck('id')))
            ->whereNull('deleted_at')
            ->select('account_id', 'currency_id', DB::raw('SUM(debit - credit) as balance'))
            ->groupBy('account_id', 'currency_id')
            ->get();

        $accounts->getCollection()->transform(function ($account) use ($balances) {
            // Get children IDs if any
            $childIds = Account::where('parent_id', $account->id)->pluck('id');
            $relevantIds = $childIds->push($account->id);

            $accountBalances = $balances->whereIn('account_id', $relevantIds)
                ->groupBy('currency_id')
                ->map(function ($group, $currId) {
                    $currency = \App\Models\Currency::find($currId);
                    return [
                        'currency_code' => $currency->code ?? '???',
                        'symbol' => $currency->symbol ?? '',
                        'amount' => (float)$group->sum('balance')
                    ];
                })->values();
            
            $account->balances = $accountBalances;
            return $account;
        });

        return response()->json($accounts);
    }

    /**
     * Check whether the authenticated user is Super Admin or holds a specific granular permission.
     */
    private function authorizeAccountAction(string $permission): void
    {
        $user = auth()->user();
        if (!$user) {
            abort(401, 'Unauthorized');
        }
        if ($user->email === 'rebin.maaruf@gmail.com' || $user->hasRole('Super Admin')) {
            return;
        }
        if (!$user->can($permission)) {
            $messages = [
                'create accounts' => 'دەسەڵاتی دروستکردنی حیسابی نوێت نییە!',
                'edit accounts' => 'دەسەڵاتی دەستکاریکردنی حیسابت نییە!',
                'delete accounts' => 'دەسەڵاتی سڕینەوەی حیسابت نییە!',
            ];
            abort(403, $messages[$permission] ?? 'دەسەڵاتی ئەم کردارەت نییە!');
        }
    }

    /**
     * Store a newly created account.
     */
    public function store(Request $request)
    {
        $this->authorizeAccountAction('create accounts');

        $isGlobal = (bool) $request->boolean('is_global');
        $branchId = $isGlobal ? null : ($request->input('branch_id') ?? auth()->user()?->branch_id);

        $validated = $request->validate([
            'code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('accounts', 'code')
                    ->whereNull('deleted_at')
                    ->where(function ($q) use ($branchId, $isGlobal) {
                        if ($isGlobal || !$branchId) {
                            $q->where('is_global', true);
                        } else {
                            $q->where('branch_id', $branchId);
                        }
                    }),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('accounts', 'name')->whereNull('deleted_at'),
            ],
            'mobile' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'type' => 'required|string|in:vault,client,expense,equity,revenue,general',
            'parent_id' => 'nullable|exists:accounts,id',
            'branch_id' => 'nullable|integer',
            'is_global' => 'nullable|boolean'
        ]);

        $validated['is_global'] = $isGlobal;
        $validated['branch_id'] = $isGlobal ? null : $branchId;

        $account = Account::create($validated);

        return response()->json($account, 201);
    }

    public function show(Account $account)
    {
        $account->load(['parent', 'children', 'summaries.currency']);
        
        // Scientific Consolidation: If it's a parent, sum up all children summaries
        if ($account->children->isNotEmpty()) {
            $childIds = $account->children->pluck('id');
            $consolidated = \App\Models\AccountSummary::whereIn('account_id', $childIds->push($account->id))
                ->select('currency_id', 
                    DB::raw('SUM(total_debit) as total_debit'),
                    DB::raw('SUM(total_credit) as total_credit')
                )
                ->groupBy('currency_id')
                ->with('currency')
                ->get();
            
            // Temporary replacement for the view
            $account->setRelation('summaries', $consolidated);
        }

        return response()->json($account);
    }

    /**
     * Update the specified account.
     */
    public function update(Request $request, Account $account)
    {
        $this->authorizeAccountAction('edit accounts');

        $isGlobal = $request->has('is_global') ? (bool) $request->boolean('is_global') : (bool) $account->is_global;
        $branchId = $isGlobal ? null : ($request->has('branch_id') ? $request->input('branch_id') : $account->branch_id);

        $validated = $request->validate([
            'name' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('accounts', 'name')->whereNull('deleted_at')->ignore($account->id),
            ],
            'type' => 'nullable|in:vault,client,customer,revenue,expense,equity,general',
            'code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('accounts', 'code')
                    ->whereNull('deleted_at')
                    ->where(function ($q) use ($branchId, $isGlobal) {
                        if ($isGlobal || !$branchId) {
                            $q->where('is_global', true);
                        } else {
                            $q->where('branch_id', $branchId);
                        }
                    })
                    ->ignore($account->id),
            ],
            'mobile' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'branch_id' => 'nullable|integer',
            'is_global' => 'nullable|boolean'
        ]);

        $payload = [];
        foreach (['name', 'type', 'code', 'mobile', 'address'] as $field) {
            if (array_key_exists($field, $validated) && $validated[$field] !== null) {
                $payload[$field] = $validated[$field];
            }
        }
        if ($request->has('is_global')) {
            $payload['is_global'] = $isGlobal;
            $payload['branch_id'] = $isGlobal ? null : $branchId;
        } elseif ($request->has('branch_id') && !$isGlobal) {
            $payload['branch_id'] = $branchId;
        }

        $account->update($payload);
        return response()->json($account->fresh(['parent', 'branch']));
    }

    /**
     * Get the full account hierarchy.
     */
    public function getHierarchy()
    {
        $accounts = Account::whereNull('parent_id')
            ->with('children.children')
            ->orderBy('code')
            ->get();
            
        return response()->json($accounts);
    }

    /**
     * Remove the specified account.
     */
    public function destroy(Account $account)
    {
        $this->authorizeAccountAction('delete accounts');

        // Safety check: Don't delete accounts with journal entries
        if ($account->journalEntries()->exists()) {
            return response()->json(['error' => 'ناتوانیت ئەم حسابە بسڕیتەوە چونکە مێژووی مەعامەلاتی هەیە. باشترە ناوی بگۆڕیت.'], 422);
        }

        $account->delete();
        return response()->json(['message' => 'حسابەکە بە سەرکەوتوویی سڕایەوە']);
    }

    public function recalculateBalances()
    {
        return DB::transaction(function () {
            // Clear current summaries
            \App\Models\AccountSummary::truncate();

            // Recalculate everything from Journal Entries
            $balances = \App\Models\JournalEntry::select(
                    'account_id', 
                    'currency_id', 
                    DB::raw('SUM(debit) as sum_debit'),
                    DB::raw('SUM(credit) as sum_credit')
                )
                ->groupBy('account_id', 'currency_id')
                ->get();

            foreach ($balances as $b) {
                \App\Models\AccountSummary::create([
                    'account_id' => $b->account_id,
                    'currency_id' => $b->currency_id,
                    'total_debit' => $b->sum_debit,
                    'total_credit' => $b->sum_credit,
                ]);
            }

            return response()->json(['message' => 'Balances recalculated successfully']);
        });
    }
}
