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
        $data = $this->validateHealthData($request);
        $data['user_id'] = auth()->id();
        UserHealthData::create($data);

        return redirect()->route('health-data.index')->with('success', 'データが保存されました');
    }

    public function edit(UserHealthData $healthData)
    {
        $this->authorize('update', $healthData);
        return view('health_data.edit', compact('healthData'));
    }

    public function update(Request $request, UserHealthData $healthData)
    {
        $this->authorize('update', $healthData);
        $data = $this->validateHealthData($request);
        $healthData->update($data);

        return redirect()->route('health-data.index')->with('success', 'データが更新されました');
    }

    public function destroy(UserHealthData $healthData)
    {
        $this->authorize('delete', $healthData);
        $healthData->delete();

        return redirect()->route('health-data.index')->with('success', 'データが削除されました');
    }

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
}