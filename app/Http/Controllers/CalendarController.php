<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mood;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        // ユーザーの気分データを取得
        $moods = Mood::where('user_id', auth()->id())
                     ->whereDate('created_at', now()->toDateString())
                     ->get();

        // 取得したデータをビューに渡す
        return view('calendar.index', [
            'events' => $moods->map(function ($mood) {
                return [
                    'title' => $mood->mood,
                    'date' => $mood->created_at->toDateString()
                ];
            })
        ]);
    }

    public function store(Request $request)
    {
        // 気分データを保存
        $mood = Mood::create([
            'user_id' => auth()->id(),
            'mood' => $request->input('mood'),
            'date' => $request->input('date')
        ]);

        return response()->json($mood);
    }
}