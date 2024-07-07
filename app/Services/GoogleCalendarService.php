<?php

namespace App\Services;

use Google\Client;
use Google\Service\Calendar;

class GoogleCalendarService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client();
        $this->client->setClientId(env('GOOGLE_CLIENT_ID'));
        $this->client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $this->client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
        $this->client->addScope(Calendar::CALENDAR);
    }

    public function getClient()
    {
        return $this->client;
    }

    public function createCalendar($summary)
    {
        $service = new Calendar($this->client);
        $calendar = new Calendar\Calendar([
            'summary' => $summary,
            'timeZone' => 'Asia/Tokyo'
        ]);

        $createdCalendar = $service->calendars->insert($calendar);
        return $createdCalendar->getId();
    }

    public function getCalendarIdByName($summary)
    {
        $service = new Calendar($this->client);
        $calendarList = $service->calendarList->listCalendarList();

        foreach ($calendarList->getItems() as $calendarListEntry) {
            if ($calendarListEntry->getSummary() === $summary) {
                return $calendarListEntry->getId();
            }
        }

        return null;
    }

    public function createEvent($calendarId, $summary, $startDate, $endDate)
    {
        $service = new Calendar($this->client);
        $event = new Calendar\Event([
            'summary' => $summary,
            'start' => ['date' => $startDate],
            'end' => ['date' => $endDate],
        ]);

        $event = $service->events->insert($calendarId, $event);

        return $event;
    }
}
