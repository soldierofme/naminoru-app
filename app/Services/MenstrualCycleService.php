<?php

namespace App\Services;

use Carbon\Carbon;

class MenstrualCycleService
{
    public function getCurrentPhase(Carbon $lastPeriodStartDate)
    {
        $today = Carbon::today();
        $daysSinceLastPeriod = $today->diffInDays($lastPeriodStartDate);

        if ($daysSinceLastPeriod <= 5) {
            return '月経期';
        } elseif ($daysSinceLastPeriod <= 14) {
            return '卵胞期';
        } elseif ($daysSinceLastPeriod <= 17) {
            return '排卵期';
        } else {
            return '黄体期';
        }
    }

    public function getRecommendations($phase)
    {
        $recommendations = [
            '月経期' => [
                '食事' => '鉄分が豊富な食品（赤身の肉、豆類、ほうれん草など）、ビタミンCが豊富な食品（柑橘類、ピーマン、ブロッコリーなど）、オメガ-3脂肪酸（サーモン、チアシードなど）',
                '運動' => '軽いウォーキングやストレッチ、ヨガ'
            ],
            '卵胞期' => [
                '食事' => '葉酸が豊富な食品（ほうれん草、アボカド、ブロッコリーなど）、ビタミンD（サプリメントや日光浴）、プロテイン（鶏肉、魚、豆類など）',
                '運動' => '高強度のトレーニングやカーディオ'
            ],
            '排卵期' => [
                '食事' => '亜鉛が豊富な食品（牡蠣、赤身の肉、ナッツ類）、ビタミンB6（バナナ、鶏肉、魚）、抗酸化物質（ベリー類、緑茶、ダークチョコレート）',
                '運動' => '社交活動、バランスの取れた運動'
            ],
            '黄体期' => [
                '食事' => 'マグネシウム（ナッツ類、種子類、ダークチョコレート）、ビタミンB6（バナナ、ひよこ豆、ジャガイモ）、カルシウム（乳製品、葉物野菜、サプリメント）',
                '運動' => 'ヨガ、瞑想、軽度から中度の運動（ウォーキング、ヨガ）'
            ],
        ];

        return $recommendations[$phase] ?? [];
    }
}
