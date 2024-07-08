<?php

namespace App\Http\Controllers;

use App\Models\UserHealthData;
use Illuminate\Http\Request;

class HealthDataController extends Controller
{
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
        $data = $request->validate([
            'date' => 'required|date',
            'mood' => 'required|string',
            'energy_level' => 'required|integer|min:1|max:10',
            'pain_level' => 'required|integer|min:1|max:10',
            'notes' => 'nullable|string',
        ]);

        $data['user_id'] = auth()->id();
        UserHealthData::create($data);

        return redirect()->route('health-data.index')->with('success', 'データが保存されました');
    }
}