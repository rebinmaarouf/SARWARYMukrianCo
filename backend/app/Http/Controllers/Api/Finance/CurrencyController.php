<?php

namespace App\Http\Controllers\Api\Finance;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Services\ExchangeRateService;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    /**
     * Display all currencies (for dynamic form generation).
     */
    public function index()
    {
        return response()->json(Currency::all());
    }

    /**
     * Store a newly created currency.
     */
    public function store(Request $request)
    {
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
     * Update the specified currency.
     */
    public function update(Request $request, Currency $currency)
    {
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
        $validated = $request->validate([
            'to' => 'required|string|exists:currencies,code',
            'rate' => 'required|numeric|min:0.0000001',
        ]);

        $currency = Currency::where('code', $validated['to'])->firstOrFail();

        if ($currency->is_base) {
            $usd = Currency::where('code', 'USD')->firstOrFail();
            $unitRate = ExchangeRateService::normalizeUsdUnitRate((float) $validated['rate']);
            $currency = ExchangeRateService::setRate($usd, $unitRate);
        } else {
            $unitRate = (float) $validated['rate'];
            if ($currency->code === 'USD') {
                $unitRate = ExchangeRateService::normalizeUsdUnitRate($unitRate);
            }
            $currency = ExchangeRateService::setRate($currency, $unitRate);
        }

        return response()->json([
            'message' => 'نرخی ئاڵوگۆڕ بە سەرکەوتوویی نوێکرایەوە',
            'currency' => $currency,
            'usd_rate' => ExchangeRateService::getUsdRate(),
        ]);
    }

    /**
     * Global FX Master Anchor Sync:
     * Set the master USD/IQD rate (accepts 100 USD rate like 168000 or 1 USD rate like 1680)
     * and optionally auto-update GBP, EUR, TRY, IRR across all branches & reports in one atomic call.
     */
    public function syncAnchor(Request $request)
    {
        $validated = $request->validate([
            'usd_rate' => 'required|numeric|min:1',
            'cross_rates' => 'nullable|array',
            'cross_rates.*' => 'numeric|min:0.0000001',
            'custom_rates' => 'nullable|array',
            'custom_rates.*' => 'numeric|min:0.0000001',
        ]);

        $result = ExchangeRateService::syncFromUsdAnchor(
            (float) $validated['usd_rate'],
            $validated['cross_rates'] ?? [],
            $validated['custom_rates'] ?? []
        );

        return response()->json([
            'message' => 'نرخی ناوەندی دۆلار و سەرجەم دراوەکان بۆ هەموو لقەکان نوێکرانەوە',
            ...$result,
        ]);
    }

    /**
     * Remove the specified currency.
     */
    public function destroy(Currency $currency)
    {
        $currency->delete();
        return response()->json(null, 204);
    }
}
