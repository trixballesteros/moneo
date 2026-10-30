<?php

namespace App\Http\Controllers;

use App\Services\FinanceReportService;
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
            'report' => $reports->period($request->user(), $period, $date, $metric),
            'selected_period' => $period,
            'selected_metric' => $metric,
            'anchor_date' => $date->toDateString(),
        ]);
    }

    private function date(string $value): CarbonImmutable
    {
        return preg_match('/^\d{4}-\d{2}(-\d{2})?$/', $value)
            ? CarbonImmutable::parse(strlen($value) === 7 ? $value.'-01' : $value)
            : CarbonImmutable::now();
    }
}
