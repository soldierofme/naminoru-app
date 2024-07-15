<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->query('month', Carbon::now()->format('Y-m'));
        $carbon = Carbon::createFromFormat('Y-m', $month)->startOfMonth();


        $calendar = [];
        $startOfCalendar = $carbon->copy()->startOfWeek(Carbon::SUNDAY);
        $endOfCalendar = $carbon->copy()->endOfMonth()->endOfWeek(Carbon::SATURDAY);

        for ($day = $startOfCalendar; $day->lte($endOfCalendar); $day->addDay()) {
            $calendar[] = [
                'date' => $day->format('Y-m-d'),
                'day' => $day->day,
                'isCurrentMonth' => $day->month === $carbon->month
            ];
        }

        return view('calendar', [
            'calendar' => $calendar,
            'currentMonth' => $carbon,
            'previousMonth' => $carbon->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $carbon->copy()->addMonth()->format('Y-m'),
        ]);
    }
}
