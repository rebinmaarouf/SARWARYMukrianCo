<?php

namespace App\Http\Controllers\Api\Finance;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActivityLogController extends Controller
{
    private const SENSITIVE_ACTIONS = [
        'deleted',
        'permanently_deleted',
        'iuas_reversal',
        'voided',
        'rate_update',
        'sync_anchor',
    ];

    public function index(Request $request)
    {
        $query = ActivityLog::with('user:id,name,email')->latest();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('model_type')) {
            $query->where('model_type', 'LIKE', '%' . $request->model_type . '%');
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->input('severity') === 'high') {
            $query->where(function ($q) {
                $q->whereIn('action', self::SENSITIVE_ACTIONS)
                  ->orWhere(function ($sub) {
                      $sub->where('action', 'updated')
                          ->where(function ($m) {
                              $m->where('model_type', 'LIKE', '%Account%')
                                ->orWhere('model_type', 'LIKE', '%User%')
                                ->orWhere('model_type', 'LIKE', '%Currency%');
                          });
                  });
            });
        }

        if ($search = trim((string) $request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('action', 'LIKE', "%{$search}%")
                  ->orWhere('model_type', 'LIKE', "%{$search}%")
                  ->orWhere('model_id', 'LIKE', "%{$search}%")
                  ->orWhere('ip_address', 'LIKE', "%{$search}%")
                  ->orWhere('before', 'LIKE', "%{$search}%")
                  ->orWhere('after', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'LIKE', "%{$search}%")->orWhere('email', 'LIKE', "%{$search}%"));
            });
        }

        $perPage = min(max((int) $request->input('per_page', 30), 10), 100);
        $paginated = $query->paginate($perPage);

        // Bulk-load lookup maps once per request (zero N+1) for human-readable Kurdish summaries
        $accountMap = DB::table('accounts')->pluck('name', 'id')->toArray();
        $accountCodeMap = DB::table('accounts')->pluck('code', 'id')->toArray();
        $currencyMap = DB::table('currencies')->pluck('code', 'id')->toArray();
        $branchMap = DB::table('branches')->pluck('name', 'id')->toArray();

        $paginated->getCollection()->transform(function ($log) use ($accountMap, $accountCodeMap, $currencyMap, $branchMap) {
            $log->severity = $this->computeSeverity($log);
            $log->summary = $this->buildSummary($log, $accountMap, $accountCodeMap, $currencyMap, $branchMap);
            $log->resolved_refs = $this->resolveReferences($log, $accountMap, $accountCodeMap, $currencyMap, $branchMap);
            return $log;
        });

        // Fast KPI stats (global counts for executive alert bar)
        $stats = [
            'total' => ActivityLog::count(),
            'today' => ActivityLog::whereDate('created_at', now()->toDateString())->count(),
            'created' => ActivityLog::where('action', 'created')->count(),
            'updated' => ActivityLog::where('action', 'updated')->count(),
            'sensitive' => ActivityLog::where(function ($q) {
                $q->whereIn('action', self::SENSITIVE_ACTIONS)
                  ->orWhere(function ($sub) {
                      $sub->where('action', 'updated')
                          ->where(function ($m) {
                              $m->where('model_type', 'LIKE', '%Account%')
                                ->orWhere('model_type', 'LIKE', '%User%')
                                ->orWhere('model_type', 'LIKE', '%Currency%');
                          });
                  });
            })->count(),
        ];

        $response = $paginated->toArray();
        $response['stats'] = $stats;

        return response()->json($response);
    }

    public function show($id)
    {
        return ActivityLog::with('user:id,name,email')->findOrFail($id);
    }

    private function computeSeverity(ActivityLog $log): string
    {
        $action = strtolower((string) $log->action);
        $modelShort = class_basename((string) $log->model_type);

        if (in_array($action, ['deleted', 'permanently_deleted', 'iuas_reversal', 'voided'], true)) {
            return 'critical';
        }
        if (in_array($action, ['rate_update', 'sync_anchor'], true)) {
            return 'high';
        }
        if ($action === 'updated' && in_array($modelShort, ['Account', 'User', 'Currency'], true)) {
            return 'high';
        }
        if ($action === 'updated') {
            return 'medium';
        }
        return 'normal';
    }

    private function buildSummary(ActivityLog $log, array $accounts, array $codes, array $currencies, array $branches): string
    {
        $action = strtolower((string) $log->action);
        $modelShort = class_basename((string) $log->model_type);
        $after = is_array($log->after) ? $log->after : [];
        $before = is_array($log->before) ? $log->before : [];
        $data = !empty($after) ? $after : $before;

        if ($action === 'iuas_reversal') {
            $reason = $after['reason'] ?? $after['reversal_reason'] ?? 'بێ هۆکار';
            return "پێچەوانەکردنەوەی موەحەد (IUAS Reversal) لەسەر {$this->kurdishModel($modelShort)} #{$log->model_id} — هۆکار: {$reason}";
        }

        if ($action === 'rate_update' || $action === 'sync_anchor') {
            $code = $after['currency'] ?? $after['code'] ?? ($currencies[$log->model_id] ?? '');
            $oldRate = $before['rate'] ?? $before['usd_rate'] ?? null;
            $newRate = $after['rate'] ?? $after['usd_rate'] ?? null;
            if ($oldRate !== null && $newRate !== null) {
                return "گۆڕینی نرخی دراوی {$code}: لە {$oldRate} بۆ {$newRate}";
            }
            return "نوێکردنەوەی نرخی دراو ({$code})";
        }

        if ($modelShort === 'Account') {
            $name = $data['name'] ?? ($accounts[$log->model_id] ?? "#{$log->model_id}");
            $code = $data['code'] ?? ($codes[$log->model_id] ?? '');
            if ($action === 'created') {
                return "دروستکردنی حیسابی نوێ: «{$name}» (کۆد: {$code})";
            }
            if ($action === 'deleted' || $action === 'permanently_deleted') {
                return "سڕینەوەی حیساب: «{$name}» (کۆد: {$code})";
            }
            if ($action === 'updated') {
                $changes = [];
                if (isset($after['name']) && isset($before['name'])) {
                    $changes[] = "ناو: «{$before['name']}» ← «{$after['name']}»";
                }
                if (isset($after['code']) && isset($before['code'])) {
                    $changes[] = "کۆد: {$before['code']} ← {$after['code']}";
                }
                if (isset($after['type']) && isset($before['type'])) {
                    $changes[] = "جۆر: {$before['type']} ← {$after['type']}";
                }
                $detail = !empty($changes) ? implode(' | ', $changes) : 'دەستکاریکردنی زانیارییەکان';
                return "گۆڕانکاری لە حیسابی «{$name}»: {$detail}";
            }
        }

        if ($modelShort === 'Voucher') {
            $vType = ($data['type'] ?? '') === 'receipt' ? 'قبض' : 'صرف';
            $amount = isset($data['amount']) ? number_format((float) $data['amount'], 2) : '';
            $curr = isset($data['currency_id']) ? ($currencies[$data['currency_id']] ?? '') : '';
            $acc = isset($data['account_id']) ? ($accounts[$data['account_id']] ?? '') : '';
            return $this->kurdishAction($action) . " وەسڵی {$vType}: {$amount} {$curr}" . ($acc ? " — {$acc}" : '');
        }

        if ($modelShort === 'Transaction') {
            $pair = $data['pair'] ?? '';
            $pAmt = isset($data['primary_amount']) ? number_format((float) $data['primary_amount'], 2) : '';
            $pCurr = $data['primary_currency'] ?? '';
            $rate = $data['rate'] ?? '';
            return $this->kurdishAction($action) . " ئاڵوگۆڕ ({$pair}): {$pAmt} {$pCurr}" . ($rate ? " بە نرخی {$rate}" : '');
        }

        if ($modelShort === 'Transfer') {
            $amount = isset($data['amount']) ? number_format((float) $data['amount'], 2) : '';
            $curr = isset($data['currency_id']) ? ($currencies[$data['currency_id']] ?? '') : '';
            return $this->kurdishAction($action) . " گواستنەوەی پارە: {$amount} {$curr}";
        }

        if ($modelShort === 'RegistryEntry') {
            $amount = isset($data['amount']) ? number_format((float) $data['amount'], 2) : '';
            $curr = isset($data['currency_id']) ? ($currencies[$data['currency_id']] ?? '') : '';
            $desc = $data['description'] ?? '';
            return $this->kurdishAction($action) . " تۆماری گشتی: {$amount} {$curr}" . ($desc ? " ({$desc})" : '');
        }

        if ($modelShort === 'JournalEntry') {
            $acc = isset($data['account_id']) ? ($accounts[$data['account_id']] ?? "#{$data['account_id']}") : '';
            $curr = isset($data['currency_id']) ? ($currencies[$data['currency_id']] ?? '') : '';
            $debit = (float) ($data['debit'] ?? 0);
            $credit = (float) ($data['credit'] ?? 0);
            $side = $debit > 0 ? 'مەدین ' . number_format($debit, 2) : 'دائین ' . number_format($credit, 2);
            return $this->kurdishAction($action) . " قەید: {$acc} ({$side} {$curr})";
        }

        if ($modelShort === 'User') {
            $uName = $data['name'] ?? $data['email'] ?? "#{$log->model_id}";
            return $this->kurdishAction($action) . " بەکارهێنەر: {$uName}";
        }

        return $this->kurdishAction($action) . ' ' . $this->kurdishModel($modelShort) . " #{$log->model_id}";
    }

    private function resolveReferences(ActivityLog $log, array $accounts, array $codes, array $currencies, array $branches): array
    {
        $merged = array_merge(
            is_array($log->before) ? $log->before : [],
            is_array($log->after) ? $log->after : []
        );

        $refs = [];
        foreach (['account_id', 'vault_id', 'from_account_id', 'to_account_id', 'vault_from_id', 'vault_to_id'] as $k) {
            if (!empty($merged[$k]) && isset($accounts[$merged[$k]])) {
                $c = $codes[$merged[$k]] ?? '';
                $refs[$k] = $accounts[$merged[$k]] . ($c ? " ({$c})" : '');
            }
        }
        if (!empty($merged['currency_id']) && isset($currencies[$merged['currency_id']])) {
            $refs['currency_id'] = $currencies[$merged['currency_id']];
        }
        if (!empty($merged['branch_id']) && isset($branches[$merged['branch_id']])) {
            $refs['branch_id'] = $branches[$merged['branch_id']];
        }
        return $refs;
    }

    private function kurdishModel(string $short): string
    {
        return match ($short) {
            'Account' => 'حیساب',
            'Voucher' => 'وەسڵی قبض/صرف',
            'Transaction' => 'ئاڵوگۆڕی دراو',
            'Transfer' => 'گواستنەوە',
            'RegistryEntry' => 'تۆماری گشتی',
            'JournalEntry' => 'قەیدی ڕۆژنامە',
            'Currency' => 'دراو',
            'User' => 'بەکارهێنەر',
            default => $short,
        };
    }

    private function kurdishAction(string $action): string
    {
        return match ($action) {
            'created' => 'دروستکردنی',
            'updated' => 'گۆڕانکاری لە',
            'deleted' => 'سڕینەوەی',
            'permanently_deleted' => 'سڕینەوەی یەکجاری',
            'restored' => 'گەڕاندنەوەی',
            'iuas_reversal' => 'پێچەوانەکردنەوەی موەحەد',
            'voided' => 'پوچەڵکردنەوەی',
            default => $action,
        };
    }
}
