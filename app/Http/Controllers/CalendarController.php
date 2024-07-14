<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\HealthRecord;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->query('month', now()->format('Y-m'));
        $carbon = Carbon::createFromFormat('Y-m', $month)->startOfMonth();

        $calendarData = $this->generateCalendarData($carbon);

        // デバッグ情報を追加
        \Log::info('Calendar Data:', $calendarData);

        // null チェックを追加
        if (!isset($calendarData['start']) || !isset($calendarData['end'])) {
            // エラーハンドリング（例: エラーページにリダイレクト）
            return redirect()->route('error')->with('message', 'カレンダーデータの生成に失敗しました。');
        }

        $healthRecords = $this->getHealthRecords($calendarData['start'], $calendarData['end']);
        $calendar = $this->mergeCalendarWithHealthRecords($calendarData['calendar'], $healthRecords);

        return view('calendar', [
            'calendar' => $calendar,
            'currentMonth' => $carbon,
            'previousMonth' => $carbon->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $carbon->copy()->addMonth()->format('Y-m'),
        ]);
    }

    private function generateCalendarData(Carbon $carbon)
    {
        $startOfCalendar = $carbon->copy()->startOfMonth()->startOfWeek(Carbon::SUNDAY);
        $endOfCalendar = $carbon->copy()->endOfMonth()->endOfWeek(Carbon::SATURDAY);

        $calendar = [];
        for ($day = $startOfCalendar->copy(); $day->lte($endOfCalendar); $day->addDay()) {
            $calendar[] = [
                'date' => $day->format('Y-m-d'),
                'day' => $day->day,
                'isCurrentMonth' => $day->month === $carbon->month
            ];
        }

        return [
            'calendar' => $calendar,
            'start' => $startOfCalendar,
            'end' => $endOfCalendar,
        ];
    }

    private function getHealthRecords(Carbon $start, Carbon $end)
    {
        return HealthRecord::forUser(auth()->id())
            ->whereBetween('date', [$start, $end])
            ->get()
            ->keyBy('date');
    }

    private function mergeCalendarWithHealthRecords(array $calendar, $healthRecords)
    {
        return array_map(function ($day) use ($healthRecords) {
            $day['healthRecord'] = $healthRecords[$day['date']] ?? null;
            return $day;
        }, $calendar);
    }
}