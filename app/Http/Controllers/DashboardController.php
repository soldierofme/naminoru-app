<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Services\MenstrualCycleService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    protected $menstrualCycleService;

    public function __construct(MenstrualCycleService $menstrualCycleService)
    {
        $this->menstrualCycleService = $menstrualCycleService;
    }

    public function index()
    {
        // ユーザーの最後の生理開始日を取得（ここでは固定値を使用しています。実際はユーザーの入力から取得します）
        $lastPeriodStartDate = Carbon::parse('2024-06-25'); // 例として2024年6月25日

        $currentPhase = $this->menstrualCycleService->getCurrentPhase($lastPeriodStartDate);
        $recommendations = $this->menstrualCycleService->getRecommendations($currentPhase);

        return view('dashboard', compact('currentPhase', 'recommendations'));
    }


public function show()
    {
        $familyData = [
            [
                'name' => 'ようこ',
                'initials' => 'Y',
                'temperature' => '体温 +0.7',
                'medication' => '次回生理予定日',
                'weight' => '体重データ',
                'sleep' => '睡眠データ',
                'hospital_visit' => '病院通院データ',
                'vaccination' => '予防接種データ'
            ],
            [
                'name' => 'パパ',
                'initials' => 'P',
                'temperature' => '体温 +0.7',
                'medication' => '',
                'weight' => '体重データ',
                'sleep' => '睡眠データ',
                'hospital_visit' => '病院通院データ',
                'vaccination' => '予防接種データ'
            ],
            // 他のメンバーのデータも同様に追加
        ];

        return view('dashboard', ['familyData' => $familyData]);
    }

}
