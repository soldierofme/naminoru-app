<?php

namespace App\Http\Controllers;

use App\Services\GoogleCalendarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GoogleCalendarController extends Controller
{
    protected $googleCalendarService;

    public function __construct(GoogleCalendarService $googleCalendarService)
    {
        $this->googleCalendarService = $googleCalendarService;
    }

    public function connect()
    {
        try {
            $authUrl = $this->googleCalendarService->getAuthUrl();
            Log::info('Client config: ', $this->googleCalendarService->getClientConfig());
            Log::info('Redirecting to Auth URL: ' . $authUrl);
            return redirect($authUrl);
        } catch (\Exception $e) {
            Log::error('Google Calendar authentication error: ' . $e->getMessage());
            return redirect()->route('google-calendar.connect')->with('error', 'Failed to connect to Google Calendar. Please try again.');
        }
    }

    public function callback(Request $request)
    {
        try {
            $code = $request->get('code');
            $token = $this->googleCalendarService->fetchAccessTokenWithAuthCode($code);
            
            session(['google_calendar_token' => $token]);

            return redirect()->route('calendar')->with('success', 'Google Calendar connected successfully!');
        } catch (\Exception $e) {
            Log::error('Google Calendar callback error: ' . $e->getMessage());
            return redirect()->route('google-calendar.connect')->with('error', 'Failed to complete Google Calendar authentication. Please try again.');
        }
    }

    public function getEvents()
    {
        try {
            $token = session('google_calendar_token');
            if (!$token) {
                throw new \Exception('Google Calendar token not found in session.');
            }

            $this->googleCalendarService->setAccessToken($token);

            $calendarService = $this->googleCalendarService->getCalendarService();
            
            $calendarId = 'primary';
            $optParams = [
                'maxResults' => 10,
                'orderBy' => 'startTime',
                'singleEvents' => true,
                'timeMin' => date('c'),
            ];

            $results = $calendarService->events->listEvents($calendarId, $optParams);
            $events = $results->getItems();

            return view('calendar.events', compact('events'));
        } catch (\Exception $e) {
            Log::error('Google Calendar getEvents error: ' . $e->getMessage());
            return redirect()->route('google-calendar.connect')->with('error', 'Failed to fetch Google Calendar events. Please reconnect your account.');
        }
    }

    public function addEvent()
    {
        // イベント追加のロジックをここに実装
        // エラーハンドリングも同様に行う
    }
}