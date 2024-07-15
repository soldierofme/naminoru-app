<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HealthLog;

class DialogflowController extends Controller
{
    public function webhook(Request $request)
    {
        // Dialogflowのリクエストを取得
        $queryText = $request->input('queryResult.queryText');
        $intent = $request->input('queryResult.intent.displayName');

        // インテントに応じた応答を処理
        $responseText = $this->handleIntent($intent, $queryText);

        // Dialogflowに返すレスポンスを作成
        $response = [
            'fulfillmentText' => $responseText,
        ];

        return response()->json($response);
    }

    private function handleIntent($intent, $queryText)
    {
        switch ($intent) {
            case '相談':
                return "どんな悩みがありますか？話してください。";
            case '体調記録':
                // 体調記録の処理
                $this->logHealthCondition($queryText);
                return "体調を記録しました。";
            default:
                return "どうしましたか？";
        }
    }

    private function logHealthCondition($condition)
    {
        // 健康状態をデータベースに保存
        $log = new HealthLog();
        $log->user_id = auth()->id();
        $log->condition = $condition;
        $log->save();
    }
}