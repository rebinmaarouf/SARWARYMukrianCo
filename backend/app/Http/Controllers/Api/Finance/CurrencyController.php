<?php

namespace App\Http\Controllers\Api\Finance;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Currency;
use App\Services\ExchangeRateService;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    private function ensureCanManageCurrencies(Request $request)
    {
        $user = $request->user();
        if (
            !$user ||
            (!$user->hasRole('Super Admin') && $user->email !== 'rebin.maaruf@gmail.com' && !$user->can('manage_currencies'))
        ) {
            abort(403, 'دەسەڵاتی ڕێکخستن و گۆڕینی نرخی دراوەکانت نییە.');
        }
    }

    private function ensureSuperAdmin(Request $request)
    {
        $user = $request->user();
        if (!$user || (!$user->hasRole('Super Admin') && $user->email !== 'rebin.maaruf@gmail.com')) {
            abort(403, 'تەنها بەڕێوەبەری گشتی (Super Admin) مافی سڕینەوەی دراوەکانی هەیە.');
        }
    }

    /**
     * Display all currencies (read-only for all authenticated branch staff).
     */
    public function index()
    {
        return response()->json(Currency::all());
    }

    /**
     * Store a newly created currency (Super Admin only).
     */
    public function store(Request $request)
    {
        $this->ensureCanManageCurrencies($request);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:currencies,code',
            'symbol' => 'required|string|max:10',
            'is_base' => 'boolean',
        ]);

        $currency = Currency::create($validated);
        return response()->json($currency, 201);
    }

    /**
     * Display the specified currency.
     */
    public function show(Currency $currency)
    {
        return response()->json($currency);
    }

    /**
     * Update the specified currency (Super Admin only).
     */
    public function update(Request $request, Currency $currency)
    {
        $this->ensureCanManageCurrencies($request);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:currencies,code,' . $currency->id,
            'symbol' => 'required|string|max:10',
            'is_base' => 'boolean',
        ]);

        $currency->update($validated);
        return response()->json($currency);
    }

    public function updateRate(Request $request)
    {
        $this->ensureCanManageCurrencies($request);

        $validated = $request->validate([
            'to' => 'required|string|exists:currencies,code',
            'rate' => 'required|numeric|min:0.0000001',
        ]);

        $currency = Currency::where('code', $validated['to'])->firstOrFail();
        $targetCurrency = $currency->is_base ? Currency::where('code', 'USD')->firstOrFail() : $currency;
        $oldRate = $targetCurrency->current_rate;

        $unitRate = (float) $validated['rate'];
        if ($targetCurrency->code === 'USD') {
            $unitRate = ExchangeRateService::normalizeUsdUnitRate($unitRate);
        }

        $updatedCurrency = ExchangeRateService::setRate($targetCurrency, $unitRate);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'fx_rate_updated',
            'model_type' => Currency::class,
            'model_id' => $updatedCurrency->id,
            'before' => ['code' => $updatedCurrency->code, 'rate' => $oldRate],
            'after' => ['code' => $updatedCurrency->code, 'rate' => $unitRate],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'message' => 'نرخی ئاڵوگۆڕ بە سەرکەوتوویی نوێکرایەوە',
            'currency' => $updatedCurrency,
            'usd_rate' => ExchangeRateService::getUsdRate(),
        ]);
    }

    /**
     * Global FX Master Anchor Sync (Super Admin only).
     * Set the master USD/IQD rate (accepts 100 USD rate like 168000 or 1 USD rate like 1680)
     * and optionally auto-update GBP, EUR, TRY, IRR across all branches & reports in one atomic call.
     */
    public function syncAnchor(Request $request)
    {
        $this->ensureCanManageCurrencies($request);

        $validated = $request->validate([
            'usd_rate' => 'required|numeric|min:1',
            'cross_rates' => 'nullable|array',
            'cross_rates.*' => 'numeric|min:0.0000001',
            'custom_rates' => 'nullable|array',
            'custom_rates.*' => 'numeric|min:0.0000001',
        ]);

        $beforeRates = Currency::where('is_base', false)->get()
            ->mapWithKeys(fn ($c) => [$c->code => $c->current_rate])
            ->toArray();

        $result = ExchangeRateService::syncFromUsdAnchor(
            (float) $validated['usd_rate'],
            $validated['cross_rates'] ?? [],
            $validated['custom_rates'] ?? []
        );

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'fx_anchor_synced',
            'model_type' => Currency::class,
            'model_id' => Currency::where('code', 'USD')->value('id') ?? 2,
            'before' => $beforeRates,
            'after' => $result['updated_rates'],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'message' => 'نرخی ناوەندی دۆلار و سەرجەم دراوەکان بۆ هەموو لقەکان نوێکرانەوە',
            ...$result,
        ]);
    }

    /**
     * Remove the specified currency (Super Admin only).
     */
    public function destroy(Request $request, Currency $currency)
    {
        $this->ensureSuperAdmin($request);

        $currency->delete();
        return response()->json(null, 204);
    }
}
