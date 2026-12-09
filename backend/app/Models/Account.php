<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\HasAudit;
use App\Traits\BelongsToBranch;

class Account extends Model
{
    use SoftDeletes, HasAudit, BelongsToBranch;

    protected $fillable = [
        'code',
        'name',
        'mobile',
        'address',
        'type',
        'balance',
        'parent_id',
        'branch_id',
        'is_global',
    ];

    /**
     * Hierarchy Relations
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Account::class, 'parent_id');
    }

    /**
     * Accounting Relations
     */
    public function journalEntries(): HasMany
    {
        return $this->hasMany(JournalEntry::class);
    }

    public function summaries(): HasMany
    {
        return $this->hasMany(AccountSummary::class);
    }

    /**
     * Get balance for a specific currency from the summary table.
     */
    public function getBalance($currencyId)
    {
        $summary = $this->summaries()->where('currency_id', $currencyId)->first();
        return $summary ? $summary->balance : 0;
    }

    /**
     * Authoritative IUAS (Iraqi Unified Accounting System) group classification.
     *
     * Priority 1: Explicit account `type` ALWAYS wins (prevents a client with code "5555"
     * or "4444" from ever being misclassified as an Expense or Revenue).
     * Priority 2: Code-prefix fallback ONLY for untyped/general accounts (excluding 9999 bridging).
     *
     * @return string One of: 'assets', 'liabilities', 'revenues', 'expenses', 'bridging', 'other'
     */
    public function iuasGroup(): string
    {
        $type = strtolower((string) ($this->type ?? ''));
        $code = (string) ($this->code ?? '');

        if ($code === '9999') {
            return 'bridging';
        }

        if ($type === 'revenue') return 'revenues';
        if ($type === 'expense') return 'expenses';
        if (in_array($type, ['vault', 'client', 'customer', 'asset', 'receivable'], true)) return 'assets';
        if (in_array($type, ['equity', 'liability', 'payable'], true)) return 'liabilities';

        // Fallback strictly for 'general' / legacy untyped accounts
        if (str_starts_with($code, '4')) return 'revenues';
        if (str_starts_with($code, '3') || str_starts_with($code, '5')) return 'expenses';
        if (str_starts_with($code, '2')) return 'liabilities';
        if (str_starts_with($code, '1')) return 'assets';

        return 'other';
    }

    public function isProfitAndLoss(): bool
    {
        return in_array($this->iuasGroup(), ['revenues', 'expenses'], true);
    }

    public function isDebitNormal(): bool
    {
        return in_array($this->iuasGroup(), ['assets', 'expenses'], true);
    }

    /**
     * Scope: Filter accounts by authoritative IUAS group ('assets' | 'liabilities' | 'revenues' | 'expenses').
     */
    public function scopeIuasGroup($query, string $group)
    {
        $code = 'accounts.code';
        $type = 'accounts.type';

        return match ($group) {
            'revenues' => $query->where(function ($q) use ($code, $type) {
                $q->where($type, 'revenue')
                  ->orWhere(function ($fallback) use ($code, $type) {
                      $fallback->where(function ($t) use ($type) {
                          $t->whereNull($type)->orWhere($type, '')->orWhere($type, 'general');
                      })->where($code, '!=', '9999')->where($code, 'LIKE', '4%');
                  });
            }),
            'expenses' => $query->where(function ($q) use ($code, $type) {
                $q->where($type, 'expense')
                  ->orWhere(function ($fallback) use ($code, $type) {
                      $fallback->where(function ($t) use ($type) {
                          $t->whereNull($type)->orWhere($type, '')->orWhere($type, 'general');
                      })->where($code, '!=', '9999')->where(function ($c) use ($code) {
                          $c->where($code, 'LIKE', '3%')->orWhere($code, 'LIKE', '5%');
                      });
                  });
            }),
            'assets' => $query->where(function ($q) use ($code, $type) {
                $q->whereIn($type, ['vault', 'client', 'customer', 'asset', 'receivable'])
                  ->orWhere(function ($fallback) use ($code, $type) {
                      $fallback->where(function ($t) use ($type) {
                          $t->whereNull($type)->orWhere($type, '')->orWhere($type, 'general');
                      })->where($code, '!=', '9999')->where($code, 'LIKE', '1%');
                  });
            }),
            'liabilities' => $query->where(function ($q) use ($code, $type) {
                $q->whereIn($type, ['equity', 'liability', 'payable'])
                  ->orWhere(function ($fallback) use ($code, $type) {
                      $fallback->where(function ($t) use ($type) {
                          $t->whereNull($type)->orWhere($type, '')->orWhere($type, 'general');
                      })->where($code, '!=', '9999')->where($code, 'LIKE', '2%');
                  });
            }),
            default => $query->whereRaw('1 = 0'),
        };
    }

    /**
     * Scope: Search by code or name (ultra-fast lookup).
     */
    public function scopeSearch($query, $term)
    {
        return $query->where(function ($q) use ($term) {
            // Priority: Start match for code, partial match for name
            $q->where('code', 'LIKE', "{$term}%")
              ->orWhere('name', 'LIKE', "%{$term}%")
              ->orWhere('mobile', 'LIKE', "{$term}%");
        })->orderByRaw("CASE 
            WHEN code = ? THEN 1 
            WHEN code LIKE ? THEN 2 
            WHEN name LIKE ? THEN 3 
            ELSE 4 END", [$term, "{$term}%", "{$term}%"]);
    }

    /**
     * Legacy Relations
     */
    public function debtorEntries()
    {
        return $this->hasMany(RegistryEntry::class, 'debtor_account_id');
    }

    public function creditorEntries()
    {
        return $this->hasMany(RegistryEntry::class, 'creditor_account_id');
    }
}
