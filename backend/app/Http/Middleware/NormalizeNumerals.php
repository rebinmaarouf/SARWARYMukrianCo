<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Global Enterprise Numeral Normalization Middleware.
 *
 * Converts Eastern Arabic (٠-٩) and Persian/Kurdish (۰-۹) digits in all incoming
 * API payloads into ASCII Western digits (0-9) before validation & controllers run.
 * Never touches passwords or secret fields.
 */
class NormalizeNumerals
{
    /**
     * Sensitive fields that must NEVER be altered.
     */
    private const EXCLUDED_KEYS = [
        'password',
        'password_confirmation',
        'current_password',
        'new_password',
        'token',
        'secret',
    ];

    /**
     * Monetary / numeric fields where thousands separators (commas/spaces)
     * should also be stripped safely if the result is numeric.
     */
    private const NUMERIC_KEYS = [
        'amount',
        'primary_amount',
        'secondary_amount',
        'rate',
        'usd_rate',
        'exchange_rate',
        'system_rate',
        'unit_rate',
        'usd_anchor_100',
        'commission',
        'commission_amount',
        'commission_amount_2',
        'commission_1',
        'commission_2',
        'balance',
        'debit',
        'credit',
        'otp',
        'two_factor_code',
    ];

    private const DIGIT_MAP = [
        '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
        '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
        '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
        '٫' => '.',
        '٬' => ',',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $input = $request->all();

        if (!empty($input)) {
            $normalized = $this->normalizeArray($input);
            $request->merge($normalized);
        }

        return $next($request);
    }

    private function normalizeArray(array $data): array
    {
        foreach ($data as $key => $value) {
            $keyLower = is_string($key) ? strtolower($key) : '';

            if (in_array($keyLower, self::EXCLUDED_KEYS, true)) {
                continue;
            }

            if (is_array($value)) {
                $data[$key] = $this->normalizeArray($value);
            } elseif (is_string($value)) {
                $converted = strtr($value, self::DIGIT_MAP);

                if (in_array($keyLower, self::NUMERIC_KEYS, true)) {
                    $stripped = str_replace([',', ' '], '', $converted);
                    if (is_numeric($stripped)) {
                        $converted = $stripped;
                    }
                }

                $data[$key] = $converted;
            }
        }

        return $data;
    }
}
