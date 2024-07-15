<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google_Client;
use Google_Service_Calendar;

class GoogleCalendarController extends Controller
{
    protected $client;

    public function __construct()
    {
        $clientId = env('GOOGLE_CLIENT_ID');
        $clientSecret = env('GOOGLE_CLIENT_SECRET');
        $redirectUri = env('GOOGLE_REDIRECT_URI');

        // 環境変数をデバッグ出力
        /* dd($clientId, $clientSecret, $redirectUri); */

        $this->client = new Google_Client();
        $this->client->setClientId($clientId);
        $this->client->setClientSecret($clientSecret);
        $this->client->setRedirectUri($redirectUri);
        $this->client->addScope(Google_Service_Calendar::CALENDAR);
    }

    public function redirectToGoogle()
    {
        $authUrl = $this->client->createAuthUrl();
        return redirect()->away($authUrl);
    }

    public function handleGoogleCallback(Request $request)
    {
        if ($request->has('code')) {
            $this->client->fetchAccessTokenWithAuthCode($request->code);
            $accessToken = $this->client->getAccessToken();
            $request->session()->put('google_calendar_access_token', $accessToken);
            return redirect()->route('add-event');
        }

        return redirect()->route('google.redirect')->withErrors('Missing authorization code.');
    }

    public function addEvent(Request $request)
    {
        $accessToken = session('google_calendar_access_token');
        if (!$accessToken) {
            return redirect()->route('google.redirect');
        }

        $this->client->setAccessToken($accessToken);

        $service = new Google_Service_Calendar($this->client);

        // サンプルイベントの作成
        $event = new \Google_Service_Calendar_Event([
            'summary' => 'Sample Event',
            'location' => '800 Howard St., San Francisco, CA 94103',
            'description' => 'A chance to hear more about Google\'s developer products.',
            'start' => [
                'dateTime' => '2024-07-05T09:00:00-07:00',
                'timeZone' => 'America/Los_Angeles',
            ],
            'end' => [
                'dateTime' => '2024-07-05T17:00:00-07:00',
                'timeZone' => 'America/Los_Angeles',
            ],
            'recurrence' => [
                'RRULE:FREQ=DAILY;COUNT=2'
            ],
            'attendees' => [
                ['email' => 'lpage@example.com'],
                ['email' => 'sbrin@example.com'],
            ],
            'reminders' => [
                'useDefault' => FALSE,
                'overrides' => [
                    ['method' => 'email', 'minutes' => 24 * 60],
                    ['method' => 'popup', 'minutes' => 10],
                ],
            ],
        ]);

        $calendarId = 'primary';
        $event = $service->events->insert($calendarId, $event);

        return redirect()->route('dashboard')->with('success', 'Event created: ' . $event->htmlLink);
    }
}
