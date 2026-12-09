<?php

namespace App\Services;

use App\Models\Currency;
use App\Models\ExchangeRate;
use Illuminate\Support\Facades\DB;

class ExchangeRateService
{
    public const DEFAULT_USD_FALLBACK = 1500.0;

    /**
     * Get the authoritative unit IQD exchange rate for any currency code.
     * Always resolves the newest rate by (date DESC, id DESC) across all branches.
     */
    public static function getRate(string $code, ?string $asOfDate = null): float
    {
        $code = strtoupper(trim($code));
        if ($code === 'IQD') {
            return 1.0;
        }

        $currency = Currency::where('code', $code)->first();
        if (!$currency) {
            return $code === 'USD' ? self::DEFAULT_USD_FALLBACK : 1.0;
        }

        if ($currency->is_base) {
            return 1.0;
        }

        return self::getRateForCurrency($currency, $asOfDate);
    }

    /**
     * Get authoritative unit IQD rate for a Currency model.
     */
    public static function getRateForCurrency(Currency $currency, ?string $asOfDate = null): float
    {
        if ($currency->is_base) {
            return 1.0;
        }

        $query = ExchangeRate::where('currency_id', $currency->id);
        if ($asOfDate) {
            $query->where('date', '<=', $asOfDate);
        }

        $latest = $query->orderByDesc('date')->orderByDesc('id')->value('rate');
        if ($latest !== null && (float) $latest > 0) {
            return (float) $latest;
        }

        $fallback = (float) ($currency->exchange_rate_to_base ?? 0);
        if ($fallback > 0) {
            return $fallback;
        }

        return $currency->code === 'USD' ? self::DEFAULT_USD_FALLBACK : 1.0;
    }

    /**
     * Single source of truth for the official USD -> IQD unit rate across all branches & reports.
     */
    public static function getUsdRate(?string $asOfDate = null): float
    {
        $rate = self::getRate('USD', $asOfDate);
        return $rate > 1 ? $rate : self::DEFAULT_USD_FALLBACK;
    }

    /**
     * Normalize USD input: supports entering either 100 USD rate (e.g. 168000) or 1 USD unit rate (e.g. 1680).
     */
    public static function normalizeUsdUnitRate(float $inputRate): float
    {
        return $inputRate >= 10000 ? ($inputRate / 100.0) : $inputRate;
    }

    /**
     * Persist an official unit IQD rate for a currency and synchronize currencies.exchange_rate_to_base.
     */
    public static function setRate(Currency $currency, float $unitRate, ?string $date = null): Currency
    {
        $date = $date ?? now()->format('Y-m-d');

        ExchangeRate::updateOrCreate(
            ['currency_id' => $currency->id, 'date' => $date],
            ['rate' => $unitRate]
        );

        $currency->exchange_rate_to_base = $unitRate;
        $currency->save();

        return $currency->fresh();
    }

    /**
     * Enterprise FX Anchor Update:
     * Sets the Master USD/IQD rate and optionally auto-recalculates other currencies (GBP, EUR, TRY, etc.)
     * using live global cross-rates (units per 1 USD) or explicit custom IQD unit rates.
     */
    public static function syncFromUsdAnchor(
        float $usdInputRate,
        array $crossRatesPerUsd = [],
        array $customUnitRates = [],
        ?string $date = null
    ): array {
        $date = $date ?? now()->format('Y-m-d');
        $usdUnitRate = self::normalizeUsdUnitRate($usdInputRate);

        return DB::transaction(function () use ($usdUnitRate, $crossRatesPerUsd, $customUnitRates, $date) {
            $updated = [];

            $usd = Currency::where('code', 'USD')->firstOrFail();
            self::setRate($usd, $usdUnitRate, $date);
            $updated['USD'] = $usdUnitRate;

            $otherCurrencies = Currency::where('is_base', false)
                ->where('code', '!=', 'USD')
                ->get();

            foreach ($otherCurrencies as $currency) {
                $code = $currency->code;

                if (isset($customUnitRates[$code]) && (float) $customUnitRates[$code] > 0) {
                    $unitRate = (float) $customUnitRates[$code];
                    self::setRate($currency, $unitRate, $date);
                    $updated[$code] = $unitRate;
                    continue;
                }

                // Auto-calculate from global cross-rate (e.g. 1 USD = 0.79 GBP => 1 GBP = usdUnitRate / 0.79 IQD)
                if (isset($crossRatesPerUsd[$code]) && (float) $crossRatesPerUsd[$code] > 0) {
                    $unitsPerUsd = (float) $crossRatesPerUsd[$code];
                    $unitRate = round($usdUnitRate / $unitsPerUsd, 6);
                    if ($unitRate > 0) {
                        self::setRate($currency, $unitRate, $date);
                        $updated[$code] = $unitRate;
                    }
                }
            }

            return [
                'date' => $date,
                'usd_unit_rate' => $usdUnitRate,
                'usd_100_rate' => round($usdUnitRate * 100, 2),
                'updated_rates' => $updated,
                'currencies' => Currency::all(),
            ];
        });
    }
}
