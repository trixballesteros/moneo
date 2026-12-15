<?php

namespace App\Support;

use Carbon\CarbonImmutable;

final class FinanceDate
{
    public static function now(): CarbonImmutable
    {
        return CarbonImmutable::now(config()->string('app.finance_timezone'));
    }
}
