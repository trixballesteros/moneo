<?php

namespace App\Support;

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

    public static function formatPeso(string $amount): string
    {
        $normalized = self::normalize($amount);
        $negative = str_starts_with($normalized, '-');
        $normalized = ltrim($normalized, '-');

        [$whole, $fraction] = explode('.', $normalized, 2);

        return ($negative ? '-' : '').'₱'.number_format((int) $whole, 0, '.', ',').'.'.$fraction;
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
}
