<?php

namespace App\Listeners;

use App\Actions\Finance\PersistPendingExpense;
use App\Models\User;
use Illuminate\Auth\Events\Login;

class PersistPendingExpenseOnLogin
{
    public function __construct(private PersistPendingExpense $persistPendingExpense) {}

    public function handle(Login $event): void
    {
        $user = $event->user;

        if (! $user instanceof User) {
            return;
        }

        if ($this->persistPendingExpense->handle($user)) {
            redirect()->setIntendedUrl(route('today'));
        }
    }
}
