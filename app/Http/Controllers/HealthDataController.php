<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserHealthData;

class HealthDataController extends Controller
{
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

        return redirect()->route('health_data.create')->with('success', 'データが保存されました');
    }
}
