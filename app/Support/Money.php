<?php

namespace App\Support;

use App\Enums\Currency;

final class Money
{
    public static function normalize(string $amount): string
    {
        $negative = str_starts_with($amount, '-');
        $amount = ltrim($amount, '+-');

        if ($amount === '' || $amount === '.') {
            $amount = '0.00';
        }

        if (! str_contains($amount, '.')) {
            $amount .= '.00';
        }

        [$whole, $fraction] = explode('.', $amount, 2);
        $whole = ltrim($whole, '0');

        if ($whole === '') {
            $whole = '0';
        }

        $fraction = str_pad(substr($fraction, 0, 2), 2, '0');

        return ($negative ? '-' : '').$whole.'.'.$fraction;
    }

    /**
     * @param  list<string>  $amounts
     */
    public static function sum(array $amounts): string
    {
        $cents = 0;

        foreach ($amounts as $amount) {
            $cents += self::toCents($amount);
        }

        return self::fromCents($cents);
    }

    public static function format(string $amount, Currency|string $currency = Currency::Php): string
    {
        $code = $currency instanceof Currency
            ? $currency
            : (Currency::tryFrom($currency) ?? Currency::Php);
        $normalized = self::normalize($amount);
        $negative = str_starts_with($normalized, '-');
        $normalized = ltrim($normalized, '-');

        [$whole, $fraction] = explode('.', $normalized, 2);

        return ($negative ? '-' : '').$code->symbol().number_format((int) $whole, 0, '.', ',').'.'.$fraction;
    }

    public static function formatPeso(string $amount): string
    {
        return self::format($amount, Currency::Php);
    }

    public static function toCents(string $amount): int
    {
        $normalized = self::normalize($amount);
        $negative = str_starts_with($normalized, '-');
        $normalized = ltrim($normalized, '-');

        [$whole, $fraction] = explode('.', $normalized, 2);
        $cents = ((int) $whole * 100) + (int) $fraction;

        return $negative ? -$cents : $cents;
    }

    public static function fromCents(int $cents): string
    {
        $negative = $cents < 0;
        $cents = abs($cents);
        $whole = intdiv($cents, 100);
        $fraction = str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);

        return ($negative ? '-' : '').$whole.'.'.$fraction;
    }

    public static function heightPercent(string $amount, int $maxCents): int
    {
        if ($maxCents <= 0) {
            return 0;
        }

        return intdiv(self::toCents($amount) * 100, $maxCents);
    }
}
