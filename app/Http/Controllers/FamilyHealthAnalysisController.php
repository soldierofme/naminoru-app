<?php

namespace App\Http\Controllers;

use App\Models\DummyFamilyHealthData;
use Illuminate\Http\Request;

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

        return view('family-health-analysis', compact('familyMembers', 'latestData', 'averageData', 'healthTrends'));
    }
}