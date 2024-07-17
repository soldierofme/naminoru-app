<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\HospitalAppointment;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->query('month', Carbon::now()->format('Y-m'));
        $carbon = Carbon::createFromFormat('Y-m', $month)->startOfMonth();

        $calendar = [];
        $startOfCalendar = $carbon->copy()->startOfWeek(Carbon::SUNDAY);
        $endOfCalendar = $carbon->copy()->endOfMonth()->endOfWeek(Carbon::SATURDAY);

        // 該当月の全ての予約を取得
        $appointments = HospitalAppointment::whereBetween('appointment_date', [$startOfCalendar, $endOfCalendar])
            ->get()
            ->groupBy(function($appointment) {
                return $appointment->appointment_date->format('Y-m-d');
            });

        for ($day = $startOfCalendar->copy(); $day->lte($endOfCalendar); $day->addDay()) {
            $dateKey = $day->format('Y-m-d');
            $calendar[] = [
                'date' => $dateKey,
                'day' => $day->day,
                'isCurrentMonth' => $day->month === $carbon->month,
                'appointments' => $appointments->get($dateKey, collect())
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