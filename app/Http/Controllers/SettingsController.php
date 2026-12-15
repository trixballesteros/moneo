<?php

namespace App\Http\Controllers;

use App\Enums\CategoryBucket;
use App\Enums\Currency;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\StoreIncomeTypeRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Requests\UpdateCurrencyRequest;
use App\Http\Requests\UpdateIncomeTypeRequest;
use App\Models\Category;
use App\Models\IncomeType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Settings', [
            'categories' => $user->categories()->active()->orderBy('bucket')->orderBy('name')->get(['id', 'name', 'bucket'])
                ->map(fn (Category $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'bucket' => $category->bucket->value,
                ])->values(),
            'incomeTypes' => $user->incomeTypes()->whereNull('archived_at')->orderBy('name')->get(['id', 'name']),
            'buckets' => collect(CategoryBucket::cases())->map(fn (CategoryBucket $bucket): array => ['value' => $bucket->value, 'label' => $bucket->label()])->values(),
            'currency' => $user->currency->value,
            'currencies' => collect(Currency::cases())->map(fn (Currency $currency): array => [
                'value' => $currency->value,
                'label' => $currency->label(),
                'symbol' => $currency->symbol(),
            ])->values(),
        ]);
    }

    public function storeCategory(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $request->user()->categories()->create($data);

        return to_route('settings');
    }

    public function updateCategory(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return to_route('settings');
    }

    public function archiveCategory(Request $request, Category $category): RedirectResponse
    {
        abort_unless($category->user_id === $request->user()->id, 403);
        $category->update(['archived_at' => now()]);

        return to_route('settings');
    }

    public function storeIncomeType(StoreIncomeTypeRequest $request): RedirectResponse
    {
        $request->user()->incomeTypes()->create($request->validated());

        return to_route('settings');
    }

    public function archiveIncomeType(Request $request, IncomeType $incomeType): RedirectResponse
    {
        abort_unless($incomeType->user_id === $request->user()->id, 403);
        $incomeType->update(['archived_at' => now()]);

        return to_route('settings');
    }

    public function updateIncomeType(UpdateIncomeTypeRequest $request, IncomeType $incomeType): RedirectResponse
    {
        abort_unless($incomeType->user_id === $request->user()->id, 403);
        abort_if($incomeType->archived_at !== null, 404);
        $incomeType->update($request->validated());

        return to_route('settings');
    }

    public function updateCurrency(UpdateCurrencyRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($request->validated('currency') !== $user->currency->value
            && ($user->transactions()->exists() || $user->savingsAccounts()->exists()
                || $user->debtAccounts()->exists() || $user->goals()->exists())) {
            return back()->withErrors(['currency' => 'Currency is locked after you create financial records.']);
        }

        $user->update($request->validated());

        return to_route('settings');
    }
}
