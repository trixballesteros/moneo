<?php

namespace App\Enums;

enum CategoryBucket: string
{
    case Needs = 'needs';
    case Wants = 'wants';

    public function label(): string
    {
        return match ($this) {
            self::Needs => 'Needs',
            self::Wants => 'Wants',
        };
    }
}
