<?php

namespace App\Http\Controllers;

use App\Services\FinanceReportService;
use App\Support\FinanceDate;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CalendarController extends Controller
{
    public function __invoke(Request $request, FinanceReportService $reports): Response
    {
        $month = $request->string('month')->toString();
        $date = preg_match('/^\d{4}-\d{2}$/', $month) ? CarbonImmutable::parse($month.'-01') : FinanceDate::now();
        $selected = $request->string('date')->toString();
        $selectedDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $selected) ? CarbonImmutable::parse($selected) : null;

        return Inertia::render('Calendar', [
            'calendar' => $reports->calendar($request->user(), $date),
            'activity' => $selectedDate ? $reports->daily($request->user(), $selectedDate) : null,
        ]);
    }
}
