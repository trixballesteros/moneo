<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSavingsAccountRequest;
use App\Http\Requests\StoreSavingsEntryRequest;
use App\Http\Requests\UpdateSavingsAccountRequest;
use App\Http\Requests\UpdateSavingsEntryRequest;
use App\Models\SavingsAccount;
use App\Models\SavingsEntry;
use App\Support\FinanceDate;
use App\Support\Money;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class SavingsController extends Controller
{
    public function index(Request $request): Response
    {
        return $this->renderIndex($request, false);
    }

    public function settings(Request $request): Response
    {
        return $this->renderIndex($request, true);
    }

    private function renderIndex(Request $request, bool $manageOnly): Response
    {
        $user = $request->user();
        $accounts = $user->savingsAccounts()->whereNull('archived_at')
            ->with(['entries' => fn (HasMany $query) => $query->whereNull('voided_at')->orderByDesc('occurred_on')->orderByDesc('id')])
            ->get()
            ->map(function (SavingsAccount $account) use ($user): array {
                $balance = Money::sum([
                    $account->starting_balance,
                    ...$account->entries->map(fn (SavingsEntry $entry): string => (string) $entry->amount)->all(),
                ]);

                return [
                    'id' => $account->id,
                    'name' => $account->name,
                    'starting_balance' => (string) $account->starting_balance,
                    'balance' => $balance,
                    'balance_formatted' => $user->money($balance),
                    'entries' => $account->entries->map(fn (SavingsEntry $entry): array => [
                        'id' => $entry->id,
                        'amount' => (string) $entry->amount,
                        'amount_formatted' => $user->money((string) $entry->amount),
                        'note' => $entry->note,
                        'occurred_on' => $entry->occurred_on->toDateString(),
                        'occurred_on_label' => $entry->occurred_on->isoFormat('MMM D, YYYY'),
                    ])->values()->all(),
                ];
            })->values()->all();

        return Inertia::render('savings/Index', [
            'accounts' => $accounts,
            'manageOnly' => $manageOnly,
        ]);
    }

    public function updateAccount(UpdateSavingsAccountRequest $request, SavingsAccount $account): RedirectResponse
    {
        abort_unless($account->user_id === $request->user()->id, 403);
        abort_if($account->archived_at !== null, 404);
        $data = $request->validated();
        $account->update([
            'name' => $data['name'],
            'starting_balance' => Money::normalize((string) $data['starting_balance']),
        ]);

        return to_route('settings.savings');
    }

    public function archiveAccount(Request $request, SavingsAccount $account): RedirectResponse
    {
        abort_unless($account->user_id === $request->user()->id, 403);
        abort_if($account->archived_at !== null, 404);
        $account->update(['archived_at' => now()]);

        return to_route('settings.savings');
    }

    public function storeAccount(StoreSavingsAccountRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $request->user()->savingsAccounts()->create([
            'name' => $data['name'],
            'starting_balance' => Money::normalize((string) $data['starting_balance']),
        ]);

        return to_route('savings.index');
    }

    public function storeEntry(StoreSavingsEntryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        DB::transaction(function () use ($request, $data): void {
            $account = $request->user()->savingsAccounts()->whereNull('archived_at')
                ->whereKey($data['savings_account_id'])->lockForUpdate()->firstOrFail();
            $account->entries()->create([
                'amount' => Money::normalize((($data['direction'] ?? 'deposit') === 'withdrawal' ? '-' : '').$data['amount']),
                'occurred_on' => $data['occurred_on'] ?? FinanceDate::now()->toDateString(),
                'note' => $data['note'] ?? null,
            ]);
        });

        return to_route('today');
    }

    public function editEntry(Request $request, SavingsEntry $entry): Response
    {
        $entry->load('account');
        abort_unless($request->user()->id === $entry->account->user_id, 403);
        abort_if($entry->voided_at !== null, 404);

        return Inertia::render('savings/EditEntry', [
            'entry' => [
                'id' => $entry->id,
                'account' => $entry->account->name,
                'amount' => ltrim((string) $entry->amount, '-'),
                'direction' => Money::toCents((string) $entry->amount) < 0 ? 'withdrawal' : 'deposit',
                'note' => $entry->note,
                'occurred_on' => $entry->occurred_on->toDateString(),
            ],
        ]);
    }

    public function updateEntry(UpdateSavingsEntryRequest $request, SavingsEntry $entry): RedirectResponse
    {
        abort_if($entry->voided_at !== null, 404);

        $data = $request->validated();
        $withdrawal = isset($data['direction'])
            ? $data['direction'] === 'withdrawal'
            : Money::toCents((string) $entry->amount) < 0;
        $entry->update([
            'amount' => Money::normalize(($withdrawal ? '-' : '').$data['amount']),
            'occurred_on' => $data['occurred_on'],
            'note' => $data['note'] ?? null,
        ]);

        return to_route('savings.index');
    }

    public function destroyEntry(Request $request, SavingsEntry $entry): RedirectResponse
    {
        $entry->load('account');
        abort_unless($request->user()->id === $entry->account->user_id, 403);
        abort_if($entry->voided_at !== null, 404);

        $entry->void();

        return to_route('savings.index');
    }
}
