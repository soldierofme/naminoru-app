<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRecordRequest;
use App\Models\Record;

class RecordController extends Controller
{
    public function store(StoreRecordRequest $request)
    {
        $validatedData = $request->validated();

        $record = Record::create([
            'user_id' => auth()->id(), // ユーザー認証を使用している場合
            'condition' => $validatedData['condition'],
            // 他の必要なフィールド
        ]);

        return redirect()->route('input.show')->with('success', '記録が保存されました。');
    }
}