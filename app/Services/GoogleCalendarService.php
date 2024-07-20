<?php
namespace App\Services;

use Google_Client;
use Google_Service_Calendar;
use Illuminate\Support\Facades\Log;

class GoogleCalendarService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Google_Client();
        $this->client->setClientId(env('GOOGLE_CLIENT_ID'));
        $this->client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $this->client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
        $this->client->addScope(Google_Service_Calendar::CALENDAR);
        
        // デバッグモードを有効にする（開発環境のみ）
        if (app()->environment('local')) {
            $this->client->setLogger(app('log')->channel('single'));
        }
    }

    public function getAuthUrl()
    {
        try {
            $authUrl = $this->client->createAuthUrl();
            Log::info('Generated Auth URL: ' . $authUrl);
            return $authUrl;
        } catch (\Exception $e) {
            Log::error('Error generating auth URL: ' . $e->getMessage());
            throw $e;
        }
    }

    public function fetchAccessTokenWithAuthCode($code)
    {
        try {
            $token = $this->client->fetchAccessTokenWithAuthCode($code);
            Log::info('Access token fetched successfully');
            return $token;
        } catch (\Exception $e) {
            Log::error('Error fetching access token: ' . $e->getMessage());
            throw $e;
        }
    }

    public function setAccessToken($token)
    {
        $this->client->setAccessToken($token);
        Log::info('Access token set successfully');
    }

    public function getCalendarService()
    {
        try {
            return new Google_Service_Calendar($this->client);
        } catch (\Exception $e) {
            Log::error('Error creating Google_Service_Calendar: ' . $e->getMessage());
            throw $e;
        }
    }

    public function getClientConfig()
    {
        return [
            'client_id' => $this->client->getClientId(),
            'client_secret' => $this->client->getClientSecret(),
            'redirect_uri' => $this->client->getRedirectUri(),
        ];
    }
}