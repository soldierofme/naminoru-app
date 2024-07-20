<?php

namespace App\Http\Controllers;

use App\Models\FamilyMember;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HealthDashboardController extends Controller
{
    public function dashboard()
    {
        $familyMembers = FamilyMember::with('hospitalAppointments')->get();
        
        $alerts = [];
        $notifications = [];

        // 今日の情報
        $currentTemperature = 30; // 例: 外部APIから取得した現在の気温
        $currentPressure = 1013; // 例: 外部APIから取得した現在の気圧
        $menstrualCycle = 15; // 例: ユーザーの生理周期情報から計算
        $advice = "今日は暑いので、水分補給を忘れずに。"; // 例: 今日のアドバイス

        foreach ($familyMembers as $member) {
            // アラートと通知の例
            if ($member->bmi > 25) {
                $alerts[] = "{$member->name} さんのBMIが高いです。";
            }

            foreach ($member->hospitalAppointments as $appointment) {
                if (Carbon::parse($appointment->appointment_date)->isToday()) {
                    $notifications[] = "{$member->name} さんの病院予約日です。";
                }
            }

            if (Carbon::parse($member->health_checkup_date)->diffInDays(Carbon::now()) <= 7) {
                $notifications[] = "{$member->name} さんの健康診断の日が近づいています。";
            }
        }

        return view('healthdashboard', compact('familyMembers', 'alerts', 'notifications', 'currentTemperature', 'currentPressure', 'menstrualCycle', 'advice'));
    }
}
