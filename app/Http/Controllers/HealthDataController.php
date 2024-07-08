<?php

namespace App\Http\Controllers;

use App\Models\UserHealthData;
use Illuminate\Http\Request;

class HealthDataController extends Controller
{
    // Web application methods
    public function index()
    {
        $healthData = UserHealthData::where('user_id', auth()->id())
            ->orderBy('date', 'desc')
            ->paginate(10);
        return view('health_data.index', compact('healthData'));
    }

    public function create()
    {
        return view('health_data.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateHealthData($request);
        $data['user_id'] = auth()->id();
        UserHealthData::create($data);

        return redirect()->route('health-data.index')->with('success', 'データが保存されました');
    }

    // API methods
    public function apiIndex()
    {
        $healthData = UserHealthData::where('user_id', auth()->id())
            ->orderBy('date', 'desc')
            ->get();
        return response()->json($healthData);
    }

    public function apiStore(Request $request)
    {
        $data = $this->validateHealthData($request);
        $data['user_id'] = auth()->id();
        $healthData = UserHealthData::create($data);

        return response()->json($healthData, 201);
    }

    // Helper method for data validation
    private function validateHealthData(Request $request)
    {
        return $request->validate([
            'date' => 'required|date',
            'mood' => 'required|string',
            'energy_level' => 'required|integer|min:1|max:10',
            'pain_level' => 'required|integer|min:1|max:10',
            'notes' => 'nullable|string',
        ]);
    }

    // カレンダー表示用のメソッドを追加
    public function calendar()
    {
        return view('health_data.calendar');
    }

    // カレンダーデータ取得用のAPIメソッドを追加
    public function apiCalendarData()
    {
        $healthData = UserHealthData::where('user_id', auth()->id())
            ->orderBy('date', 'asc')
            ->get();

        $events = $healthData->map(function ($data) {
            return [
                'title' => "気分: {$data->mood}, エネルギー: {$data->energy_level}",
                'start' => $data->date,
                'end' => $data->date,
                'allDay' => true,
                'extendedProps' => [
                    'pain_level' => $data->pain_level,
                    'notes' => $data->notes,
                ],
            ];
        });

        return response()->json($events);
    }

}