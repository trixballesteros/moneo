<?php

namespace App\Enums;

enum Currency: string
{
    case Php = 'PHP';
    case Usd = 'USD';
    case Eur = 'EUR';

    public function symbol(): string
    {
        return match ($this) {
            self::Php => '₱',
            self::Usd => '$',
            self::Eur => '€',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Php => 'Philippine peso (₱)',
            self::Usd => 'US dollar ($)',
            self::Eur => 'Euro (€)',
        };
    }
}
