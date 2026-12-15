<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDebtAccountRequest;
use App\Http\Requests\StoreDebtPaymentRequest;
use App\Http\Requests\UpdateDebtAccountRequest;
use App\Http\Requests\UpdateDebtPaymentRequest;
use App\Models\DebtAccount;
use App\Models\DebtPayment;
use App\Support\FinanceDate;
use App\Support\Money;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class DebtController extends Controller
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
        $accounts = $user->debtAccounts()->whereNull('archived_at')
            ->with(['payments' => fn (HasMany $query) => $query->whereNull('voided_at')->orderByDesc('occurred_on')->orderByDesc('id')])
            ->get()
            ->map(function (DebtAccount $account) use ($user): array {
                $paid = Money::sum(array_values($account->payments->map(fn (DebtPayment $payment): string => (string) $payment->amount)->all()));
                $remaining = Money::fromCents(Money::toCents($account->original_amount) - Money::toCents($paid));

                return [
                    'id' => $account->id,
                    'name' => $account->name,
                    'original_amount' => (string) $account->original_amount,
                    'remaining' => $remaining,
                    'remaining_formatted' => $user->money($remaining),
                    'payments' => $account->payments->map(fn (DebtPayment $payment): array => [
                        'id' => $payment->id,
                        'amount' => (string) $payment->amount,
                        'amount_formatted' => $user->money((string) $payment->amount),
                        'note' => $payment->note,
                        'occurred_on' => $payment->occurred_on->toDateString(),
                        'occurred_on_label' => $payment->occurred_on->isoFormat('MMM D, YYYY'),
                    ])->values()->all(),
                ];
            })->values()->all();

        return Inertia::render('debt/Index', [
            'accounts' => $accounts,
            'manageOnly' => $manageOnly,
        ]);
    }

    public function updateAccount(UpdateDebtAccountRequest $request, DebtAccount $account): RedirectResponse
    {
        abort_unless($account->user_id === $request->user()->id, 403);
        abort_if($account->archived_at !== null, 404);
        $data = $request->validated();
        DB::transaction(function () use ($account, $data): void {
            $account = DebtAccount::query()->whereKey($account->id)->lockForUpdate()->firstOrFail();
            abort_if($account->archived_at !== null, 404);
            $amount = Money::normalize((string) $data['original_amount']);
            $paid = Money::sum($account->payments()->whereNull('voided_at')
                ->pluck('amount')->map(fn ($value): string => (string) $value)->values()->all());

            if (Money::toCents($amount) < min(Money::toCents($paid), Money::toCents((string) $account->original_amount))) {
                throw ValidationException::withMessages(['original_amount' => 'The original amount cannot be lower than the payments already recorded.']);
            }

            $account->update(['name' => $data['name'], 'original_amount' => $amount]);
        });

        return to_route('settings.debt');
    }

    public function archiveAccount(Request $request, DebtAccount $account): RedirectResponse
    {
        abort_unless($account->user_id === $request->user()->id, 403);
        abort_if($account->archived_at !== null, 404);
        $account->update(['archived_at' => now()]);

        return to_route('settings.debt');
    }

    public function storeAccount(StoreDebtAccountRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $request->user()->debtAccounts()->create([
            'name' => $data['name'],
            'original_amount' => Money::normalize((string) $data['original_amount']),
            'occurred_on' => $data['occurred_on'] ?? FinanceDate::now()->toDateString(),
        ]);

        return to_route('debt.index');
    }

    public function storePayment(StoreDebtPaymentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        DB::transaction(function () use ($request, $data): void {
            $account = $request->user()->debtAccounts()->whereNull('archived_at')
                ->whereKey($data['debt_account_id'])->lockForUpdate()->firstOrFail();
            $amount = Money::normalize((string) $data['amount']);
            $this->validatePaymentAmount($account, $amount);

            $account->payments()->create([
                'amount' => $amount,
                'occurred_on' => $data['occurred_on'] ?? FinanceDate::now()->toDateString(),
                'note' => $data['note'] ?? null,
            ]);
        });

        return to_route('today');
    }

    public function editPayment(Request $request, DebtPayment $payment): Response
    {
        $payment->load('account');
        abort_unless($request->user()->id === $payment->account->user_id, 403);
        abort_if($payment->voided_at !== null, 404);

        return Inertia::render('debt/EditPayment', [
            'payment' => [
                'id' => $payment->id,
                'account' => $payment->account->name,
                'amount' => (string) $payment->amount,
                'note' => $payment->note,
                'occurred_on' => $payment->occurred_on->toDateString(),
            ],
        ]);
    }

    public function updatePayment(UpdateDebtPaymentRequest $request, DebtPayment $payment): RedirectResponse
    {
        abort_if($payment->voided_at !== null, 404);

        $data = $request->validated();
        DB::transaction(function () use ($payment, $data): void {
            $account = $payment->account()->lockForUpdate()->firstOrFail();
            $payment->refresh();
            abort_if($payment->voided_at !== null, 404);
            $amount = Money::normalize((string) $data['amount']);
            $this->validatePaymentAmount($account, $amount, $payment);

            $payment->update([
                'amount' => $amount,
                'occurred_on' => $data['occurred_on'],
                'note' => $data['note'] ?? null,
            ]);
        });

        return to_route('debt.index');
    }

    private function validatePaymentAmount(DebtAccount $account, string $amount, ?DebtPayment $payment = null): void
    {
        $paid = Money::sum($account->payments()->whereNull('voided_at')
            ->when($payment, fn ($query) => $query->whereKeyNot($payment->id))
            ->pluck('amount')->map(fn ($value): string => (string) $value)->values()->all());
        $remaining = Money::toCents((string) $account->original_amount) - Money::toCents($paid);

        if (Money::toCents($amount) > max($remaining, Money::toCents((string) ($payment?->amount ?? '0')))) {
            throw ValidationException::withMessages(['amount' => 'The payment exceeds the remaining debt balance.']);
        }
    }

    public function destroyPayment(Request $request, DebtPayment $payment): RedirectResponse
    {
        $payment->load('account');
        abort_unless($request->user()->id === $payment->account->user_id, 403);
        abort_if($payment->voided_at !== null, 404);

        $payment->void();

        return to_route('debt.index');
    }
}
