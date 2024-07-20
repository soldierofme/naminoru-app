<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\HospitalAppointment;
use App\Services\GoogleCalendarService;
use App\Models\Mood;

class CalendarController extends Controller
{
    protected $googleCalendarService;

    public function __construct(GoogleCalendarService $googleCalendarService)
    {
        $this->googleCalendarService = $googleCalendarService;
    }

    public function index(Request $request)
    {
        $month = $request->query('month', Carbon::now()->format('Y-m'));
        $carbon = Carbon::createFromFormat('Y-m', $month)->startOfMonth();

        $calendar = [];
        $startOfCalendar = $carbon->copy()->startOfWeek(Carbon::SUNDAY);
        $endOfCalendar = $carbon->copy()->endOfMonth()->endOfWeek(Carbon::SATURDAY);

        // 該当月の全ての予約を取得
        $appointments = HospitalAppointment::whereBetween('appointment_date', [$startOfCalendar, $endOfCalendar])
                                           ->with('familyMember')
                                           ->get()
                                           ->groupBy(function($appointment) {
                                               return $appointment->appointment_date->format('Y-m-d');
                                           });


        // Googleカレンダーのイベントを取得
        $googleEvents = $this->getGoogleCalendarEvents($startOfCalendar, $endOfCalendar);

        for ($day = $startOfCalendar->copy(); $day->lte($endOfCalendar); $day->addDay()) {
            $dateKey = $day->format('Y-m-d');
            $dayAppointments = $appointments->get($dateKey, collect());

            // Googleカレンダーのイベントを追加
            if (isset($googleEvents[$dateKey])) {
                foreach ($googleEvents[$dateKey] as $event) {
                    $dayAppointments->push((object)[
                        'familyMember' => (object)['name' => 'Google Calendar'],
                        'hospital_name' => $event['summary'],
                        'is_google_event' => true
                    ]);
                }
            }

            $calendar[] = [
                'date' => $dateKey,
                'day' => $day->day,
                'isCurrentMonth' => $day->month === $carbon->month,
                'appointments' => $dayAppointments
            ];
        }


        // その月の気分(mood)をすべて取得@
        /* $moods = Mood::whereBetween('mood_date', [$startOfCalendar, $endOfCalendar])
         *                                    ->with('familyMember')
         *                                    ->get()
         *                                    ->groupBy(function($mood) {
         *                                        return $mood->mood_date->format('Y-m-d');
         *                                    });
         */

        foreach ($calendar as &$day) {
            $date = $day['date'];
            $mood = Mood::where('mood_date', $date)->first();
            $day['mood'] = $mood ? $mood->mood_code : null;
        }

        // for debug
        // dd($calendar);


        return view('calendar', [
            'calendar' => $calendar,
            'currentMonth' => $carbon->format('F'), // 月の名前
            'currentYear' => $carbon->year, // 年
            'previousMonth' => $carbon->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $carbon->copy()->addMonth()->format('Y-m'),
        ]);
    }

    public function showDay(Request $request, $date)
    {
        $carbon = Carbon::createFromFormat('Y-m-d', $date);

        $appointments = HospitalAppointment::whereDate('appointment_date', $date)
                                           ->with('familyMember')
                                           ->get();

        // Googleカレンダーのイベントを取得
        $googleEvents = $this->getGoogleCalendarEvents($carbon->startOfDay(), $carbon->endOfDay());

        // Googleカレンダーのイベントを追加
        if (isset($googleEvents[$date])) {
            foreach ($googleEvents[$date] as $event) {
                $appointments->push((object)[
                    'familyMember' => (object)['name' => 'Google Calendar'],
                    'hospital_name' => $event['summary'],
                    'is_google_event' => true
                ]);
            }
        }

        return view('day', [
            'date' => $carbon->format('Y-m-d'),
            'appointments' => $appointments,
        ]);
    }

    protected function getGoogleCalendarEvents(Carbon $start, Carbon $end)
    {
        try {
            $token = session('google_calendar_token');
            if (!$token) {
                return [];
            }

            $this->googleCalendarService->setAccessToken($token);
            $calendarService = $this->googleCalendarService->getCalendarService();

            $optParams = [
                'orderBy' => 'startTime',
                'singleEvents' => true,
                'timeMin' => $start->toRfc3339String(),
                'timeMax' => $end->toRfc3339String(),
            ];

            $results = $calendarService->events->listEvents('primary', $optParams);
            $events = [];

            foreach ($results->getItems() as $event) {
                $startDateTime = Carbon::parse($event->start->dateTime ?: $event->start->date);
                $dateKey = $startDateTime->format('Y-m-d');

                if (!isset($events[$dateKey])) {
                    $events[$dateKey] = [];
                }

                $events[$dateKey][] = [
                    'summary' => $event->getSummary(),
                    'start' => $startDateTime,
                ];
            }

            return $events;
        } catch (\Exception $e) {
            // エラーログを記録するなどの処理を行う
            return [];
        }
    }
}
