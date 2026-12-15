<?php

namespace App\Http\Controllers;

use App\Services\FinanceReportService;
use App\Support\FinanceDate;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function __invoke(Request $request, FinanceReportService $reports): Response
    {
        $period = in_array($request->string('period')->toString(), ['daily', 'weekly', 'monthly', 'annual'], true)
            ? $request->string('period')->toString() : 'weekly';
        $metric = in_array($request->string('metric')->toString(), ['spending', 'income', 'savings', 'debt'], true)
            ? $request->string('metric')->toString() : 'spending';
        $date = $this->date($request->string('date')->toString());

        return Inertia::render('Reports', [
            'report' => $request->user()
                ? $reports->period($request->user(), $period, $date, $metric)
                : $this->guestReport($period, $date),
            'selected_period' => $period,
            'selected_metric' => $metric,
            'anchor_date' => $date->toDateString(),
        ]);
    }

    /** @return array<string, mixed> */
    private function guestReport(string $period, CarbonImmutable $date): array
    {
        return [
            'period' => $period,
            'label' => $date->isoFormat($period === 'daily' ? 'MMMM D, YYYY' : 'MMMM YYYY'),
            'start' => $date->toDateString(),
            'end' => $date->toDateString(),
            'totals' => [
                'income_formatted' => '₱0.00',
                'expenses_formatted' => '₱0.00',
                'savings_formatted' => '₱0.00',
                'debt_formatted' => '₱0.00',
                'net_formatted' => '₱0.00',
            ],
            'breakdown' => [],
            'categories' => [],
            'daily' => null,
        ];
    }

    private function date(string $value): CarbonImmutable
    {
        return preg_match('/^\d{4}-\d{2}(-\d{2})?$/', $value)
            ? CarbonImmutable::parse(strlen($value) === 7 ? $value.'-01' : $value)
            : FinanceDate::now();
    }
}
