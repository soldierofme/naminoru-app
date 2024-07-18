<?php

namespace App\Http\Controllers;

use App\Models\FamilyMember;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class HealthAnalysisController extends Controller
{
    public function index()
    {
        $familyMembers = FamilyMember::with(['healthData' => function ($query) {
            $query->where('date', '>=', Carbon::now()->subMonths(3));
        }])->get();
        $analysisData = $this->analyzeHealthData($familyMembers);

        return view('health-analysis.index', compact('analysisData'));
    }

    private function analyzeHealthData(Collection $familyMembers)
    {
        return $familyMembers->map(function ($member) {
            return [
                'name' => $member->name,
                'weight' => $this->analyzeWeight($member->healthData),
                'bloodPressure' => $this->analyzeBloodPressure($member->healthData),
                'steps' => $this->analyzeSteps($member->healthData),
            ];
        });
    }

    private function analyzeWeight(Collection $healthData)
    {
        return [
            'average' => $healthData->avg('weight'),
            'min' => $healthData->min('weight'),
            'max' => $healthData->max('weight'),
            'trend' => $this->calculateTrend($healthData, 'weight'),
        ];
    }

    private function analyzeBloodPressure(Collection $healthData)
    {
        return [
            'averageSystolic' => $healthData->avg('systolic_pressure'),
            'averageDiastolic' => $healthData->avg('diastolic_pressure'),
            'trendSystolic' => $this->calculateTrend($healthData, 'systolic_pressure'),
            'trendDiastolic' => $this->calculateTrend($healthData, 'diastolic_pressure'),
        ];
    }

    private function analyzeSteps(Collection $healthData)
    {
        return [
            'total' => $healthData->sum('steps'),
            'average' => $healthData->avg('steps'),
            'trend' => $this->calculateTrend($healthData, 'steps'),
        ];
    }

    private function calculateTrend(Collection $data, string $field)
    {
        $sortedData = $data->sortBy('date')->pluck($field)->values();
        $count = $sortedData->count();
        
        if ($count < 2) {
            return 'Not enough data';
        }

        $x = collect(range(1, $count));
        $y = $sortedData;

        $meanX = $x->avg();
        $meanY = $y->avg();

        $numerator = $x->zip($y)->reduce(function ($carry, $point) use ($meanX, $meanY) {
            return $carry + ($point[0] - $meanX) * ($point[1] - $meanY);
        }, 0);

        $denominator = $x->reduce(function ($carry, $value) use ($meanX) {
            return $carry + pow($value - $meanX, 2);
        }, 0);

        $slope = $denominator != 0 ? $numerator / $denominator : 0;

        return $slope > 0 ? 'Increasing' : ($slope < 0 ? 'Decreasing' : 'Stable');
    }
}