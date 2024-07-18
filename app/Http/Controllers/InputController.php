<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InputController extends Controller
{
    public function show()
    {
        // ユーザーに関連する何らかのデータを取得
        $userData = auth()->user()->someRelevantData();
        
        return view('input', compact('userData'));
    }

    public function store(Request $request)
    {
        // 入力データの検証とデータベースへの保存ロジックをここに実装
    }
}