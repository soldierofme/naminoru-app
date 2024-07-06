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
}
