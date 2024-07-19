<?php

namespace App\Http\Controllers;

use App\Models\DummyFamilyHealthData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FamilyHealthAnalysisController extends Controller
{
    public function index()
    {
        $familyMembers = DummyFamilyHealthData::distinct('family_member')->pluck('family_member');

        $latestData = DummyFamilyHealthData::whereIn('date', function ($query) {
            $query->selectRaw('MAX(date)')
                ->from('dummy_family_health_data')
                ->groupBy('family_member');
        })->get();

        $averageData = DummyFamilyHealthData::selectRaw('
            family_member, 
            AVG(steps) as avg_steps, 
            AVG(weight) as avg_weight, 
            AVG(height) as avg_height, 
            AVG(bmi) as avg_bmi, 
            AVG(sleep_hours) as avg_sleep, 
            AVG(heart_rate) as avg_heart_rate
        ')
        ->groupBy('family_member')
        ->get();

        $healthTrends = DummyFamilyHealthData::select('family_member', 'date', 'bmi', 'weight', 'steps', 'sleep_hours', 'heart_rate')
            ->orderBy('date')
            ->get()
            ->groupBy('family_member');

        // アドバイス生成のためのChatGPT API呼び出し
        $advice = [];
        foreach ($familyMembers as $member) {
            $latest = $latestData->where('family_member', $member)->first();
            $average = $averageData->where('family_member', $member)->first();

            // $latest または $average が null の場合に対応
            if (!$latest || !$average) {
                $advice[$member] = "データが不足しています。";
                continue;
            }

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            ])->post('https://api.openai.com/v1/engines/davinci-codex/completions', [
                'prompt' => "Provide health advice based on the following data:\n" . 
                            "Latest Data:\n" . 
                            "Steps: {$latest->steps}\n" . 
                            "Weight: {$latest->weight}\n" . 
                            "Height: {$latest->height}\n" . 
                            "BMI: {$latest->bmi}\n" . 
                            "Sleep Hours: {$latest->sleep_hours}\n" . 
                            "Heart Rate: {$latest->heart_rate}\n\n" . 
                            "Average Data:\n" . 
                            "Steps: {$average->avg_steps}\n" . 
                            "Weight: {$average->avg_weight}\n" . 
                            "Height: {$average->avg_height}\n" . 
                            "BMI: {$average->avg_bmi}\n" . 
                            "Sleep Hours: {$average->avg_sleep}\n" . 
                            "Heart Rate: {$average->avg_heart_rate}\n",
                'max_tokens' => 150,
                'temperature' => 0.7,
            ]);

            $choices = $response->json('choices');
            $advice[$member] = isset($choices[0]['text']) ? $choices[0]['text'] : "アドバイスを生成できませんでした。";
        }

        return view('family-health-analysis', compact('familyMembers', 'latestData', 'averageData', 'healthTrends', 'advice'));
    }
}
