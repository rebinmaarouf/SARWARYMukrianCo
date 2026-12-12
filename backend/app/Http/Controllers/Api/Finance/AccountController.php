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
     * Authoritative IUAS (Iraqi Unified Accounting System) code prefixes by account type.
     */
    private const IUAS_PREFIXES = [
        'client'  => ['prefix' => '161', 'pad' => 3, 'label' => 'کڕیار و وەکیلەکان (161xxx)'],
        'vault'   => ['prefix' => '181', 'pad' => 2, 'label' => 'قاسە و سندوقەکان (181xx)'],
        'equity'  => ['prefix' => '211', 'pad' => 2, 'label' => 'سەرمایە و هاوبەشەکان (211xx)'],
        'expense' => ['prefix' => '321', 'pad' => 2, 'label' => 'مەسروفاتەکان (321xx)'],
        'revenue' => ['prefix' => '401', 'pad' => 2, 'label' => 'داهات و قازانجەکان (401xx)'],
        'general' => ['prefix' => '191', 'pad' => 2, 'label' => 'حیسابی گشتی (191xx)'],
    ];

    /**
     * Core IUAS system account codes whose accounting `type` must never be altered.
     */
    private const PROTECTED_SYSTEM_CODES = ['181', '211', '281', '321', '384', '401', '484', '9999'];

    /**
     * Suggest the next clean, conflict-free IUAS code for a given account type.
     */
    public function nextCode(Request $request)
    {
        $type = strtolower((string) $request->input('type', 'client'));
        $spec = self::IUAS_PREFIXES[$type] ?? self::IUAS_PREFIXES['client'];
        $prefix = $spec['prefix'];
        $pad = $spec['pad'];
        $expectedLen = strlen($prefix) + $pad;

        // Inspect all active (non-deleted) accounts across all branches to avoid any code collision
        $existingCodes = DB::table('accounts')
            ->whereNull('deleted_at')
            ->where('code', 'LIKE', $prefix . '%')
            ->pluck('code');

        $maxSeq = 0;
        foreach ($existingCodes as $c) {
            $c = trim((string) $c);
            if (strlen($c) >= $expectedLen && ctype_digit($c) && str_starts_with($c, $prefix)) {
                $seq = (int) substr($c, strlen($prefix));
                if ($seq > $maxSeq) {
                    $maxSeq = $seq;
                }
            }
        }

        $nextSeq = $maxSeq + 1;
        $suggested = $prefix . str_pad((string) $nextSeq, $pad, '0', STR_PAD_LEFT);

        // Safety loop in case a custom code already occupies that exact string
        while (DB::table('accounts')->whereNull('deleted_at')->where('code', $suggested)->exists()) {
            $nextSeq++;
            $suggested = $prefix . str_pad((string) $nextSeq, $pad, '0', STR_PAD_LEFT);
        }

        return response()->json([
            'type' => $type,
            'prefix' => $prefix,
            'suggested_code' => $suggested,
            'iuas_label' => $spec['label'],
        ]);
    }

    /**
     * Store a newly created account.
     */
    public function store(Request $request)
    {
        $this->authorizeAccountAction('create accounts');

        $user = auth()->user();
        $isSuperAdmin = $user && ($user->hasRole('Super Admin') || $user->email === 'rebin.maaruf@gmail.com');

        // Zero-Trust Branch Isolation: Only Super Admin may create Global accounts or target any branch
        $isGlobal = $isSuperAdmin ? (bool) $request->boolean('is_global') : false;
        $requestedBranchId = $request->input('branch_id') ?? $user?->branch_id;

        if (!$isSuperAdmin) {
            $allowedBranchIds = $user
                ? $user->branches()->pluck('branches.id')->map(fn ($id) => (int) $id)->toArray()
                : [];
            if ($user?->branch_id && !in_array((int) $user->branch_id, $allowedBranchIds, true)) {
                $allowedBranchIds[] = (int) $user->branch_id;
            }
            if ($requestedBranchId && !in_array((int) $requestedBranchId, $allowedBranchIds, true)) {
                abort(403, 'دەسەڵاتی دروستکردنی حیسابت بۆ ئەم لقە نییە!');
            }
            $branchId = $requestedBranchId ? (int) $requestedBranchId : ($allowedBranchIds[0] ?? null);
        } else {
            $branchId = $isGlobal ? null : $requestedBranchId;
        }

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('accounts', 'code')
                    ->whereNull('deleted_at')
                    ->where(function ($q) use ($branchId, $isGlobal) {
                        if ($isGlobal || !$branchId) {
                            $q->where('is_global', true);
                        } else {
                            $q->where(function ($sub) use ($branchId) {
                                $sub->where('branch_id', $branchId)->orWhere('is_global', true);
                            });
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
        ], [
            'code.required' => 'کۆدی حیساب پێویستە بنووسرێت (دەتوانیت دوگمەی پێشنیاری ئۆتۆماتیکی موەحەد بەکاربهێنیت).',
            'code.unique' => 'ئەم کۆدە پێشتر بۆ حیسابێکی تر بەکارهاتووە! تکایە کۆدێکی تر بنووسە یان کلیک لە پێشنیاری ئۆتۆماتیک بکە تا دووبارە نەبێتەوە.',
            'name.required' => 'ناوی حیساب نابێت بەتاڵ بێت.',
            'name.unique' => 'حیسابێک بەم ناوەوە پێشتر تۆمارکراوە! تکایە ناوێکی جیاواز بنووسە تا تێکەڵی حیسابی تر نەبێت.',
            'type.required' => 'تکایە جۆری حیساب دیاری بکە.',
            'type.in' => 'جۆری حیسابی هەڵبژێردراو دروست نییە.',
        ]);

        $validated['is_global'] = $isGlobal;
        $validated['branch_id'] = $isGlobal ? null : $branchId;

        $account = Account::create($validated);

        return response()->json($account->load(['parent', 'branch']), 201);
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

        $user = auth()->user();
        $isSuperAdmin = $user && ($user->hasRole('Super Admin') || $user->email === 'rebin.maaruf@gmail.com');

        // Zero-Trust Branch Isolation on account edits
        if (!$isSuperAdmin) {
            if ($account->is_global) {
                abort(403, 'تەنها سوپەر ئەدمین دەتوانێت دەستکاری حیسابی گشتی (Global) بکات!');
            }
            $allowedBranchIds = $user
                ? $user->branches()->pluck('branches.id')->map(fn ($id) => (int) $id)->toArray()
                : [];
            if ($user?->branch_id && !in_array((int) $user->branch_id, $allowedBranchIds, true)) {
                $allowedBranchIds[] = (int) $user->branch_id;
            }
            if ($account->branch_id && !in_array((int) $account->branch_id, $allowedBranchIds, true)) {
                abort(403, 'دەسەڵاتی دەستکاریکردنی حیسابی لقی ترت نییە!');
            }
            $isGlobal = false;
            $requestedBranchId = $request->has('branch_id') ? $request->input('branch_id') : $account->branch_id;
            if ($requestedBranchId && !in_array((int) $requestedBranchId, $allowedBranchIds, true)) {
                abort(403, 'دەسەڵاتی گواستنەوەی حیساب بۆ لقی ترت نییە!');
            }
            $branchId = $requestedBranchId ? (int) $requestedBranchId : $account->branch_id;
        } else {
            $isGlobal = $request->has('is_global') ? (bool) $request->boolean('is_global') : (bool) $account->is_global;
            $branchId = $isGlobal ? null : ($request->has('branch_id') ? $request->input('branch_id') : $account->branch_id);
        }

        // Core IUAS Protection: Prevent accidentally changing type of system accounts (e.g., 401 revenue -> vault)
        if (
            in_array((string) $account->code, self::PROTECTED_SYSTEM_CODES, true)
            && $request->filled('type')
            && strtolower((string) $request->input('type')) !== strtolower((string) $account->type)
        ) {
            return response()->json([
                'message' => "ناتوانیت جۆری حیسابی بنەڕەتی سیستەم («{$account->code} - {$account->name}») بگۆڕیت چونکە ژمێریاری موەحەد تێکدەدات! تەنها دەتوانیت ناوەکەی بگۆڕیت.",
            ], 422);
        }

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
                            $q->where(function ($sub) use ($branchId) {
                                $sub->where('branch_id', $branchId)->orWhere('is_global', true);
                            });
                        }
                    })
                    ->ignore($account->id),
            ],
            'mobile' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'branch_id' => 'nullable|integer',
            'is_global' => 'nullable|boolean'
        ], [
            'code.unique' => 'ئەم کۆدە پێشتر بۆ حیسابێکی تر بەکارهاتووە! تکایە کۆدێکی جیاواز بنووسە.',
            'name.unique' => 'حیسابێکی تر بەم ناوەوە هەیە! تکایە ناوێکی جیاواز هەڵبژێرە.',
            'type.in' => 'جۆری حیسابەکە دروست نییە.',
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

        // Core IUAS Protection: Prevent deleting foundational system accounts
        if (in_array((string) $account->code, self::PROTECTED_SYSTEM_CODES, true)) {
            return response()->json([
                'error' => "ناتوانیت حیسابی بنەڕەتی سیستەم («{$account->code} - {$account->name}») بسڕیتەوە چونکە سیستەمی موەحەد پێویستی پێیەتی!",
            ], 422);
        }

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
