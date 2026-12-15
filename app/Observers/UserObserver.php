<?php

namespace App\Observers;

use App\Actions\Finance\SeedDefaultCategories;
use App\Models\User;

class UserObserver
{
    public function created(User $user): void
    {
        app(SeedDefaultCategories::class)->handle($user);
        $user->incomeTypes()->createMany([
            ['name' => 'Salary'],
            ['name' => 'Sideline'],
            ['name' => 'Other Income'],
        ]);
    }
}
