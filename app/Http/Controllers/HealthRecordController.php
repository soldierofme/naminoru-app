<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HealthRecord;

class HealthRecordController extends Controller
{
    /**
     * Display a listing of the health records.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $healthRecords = HealthRecord::all();
        return view('health-records.index', compact('healthRecords'));
    }

    /**
     * Show the form for creating a new health record.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('health-records.create');
    }

    /**
     * Store a newly created health record in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'date' => 'required|date',
            'weight' => 'required|numeric',
            'height' => 'required|numeric',
            'blood_pressure' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $healthRecord = HealthRecord::create($validatedData);

        return redirect()->route('health-records.show', $healthRecord)
                         ->with('success', 'Health record created successfully.');
    }

    /**
     * Display the specified health record.
     *
     * @param  \App\Models\HealthRecord  $healthRecord
     * @return \Illuminate\Http\Response
     */
    public function show(HealthRecord $healthRecord)
    {
        return view('health-records.show', compact('healthRecord'));
    }

    /**
     * Show the form for editing the specified health record.
     *
     * @param  \App\Models\HealthRecord  $healthRecord
     * @return \Illuminate\Http\Response
     */
    public function edit(HealthRecord $healthRecord)
    {
        return view('health-records.edit', compact('healthRecord'));
    }

    /**
     * Update the specified health record in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\HealthRecord  $healthRecord
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, HealthRecord $healthRecord)
    {
        $validatedData = $request->validate([
            'date' => 'required|date',
            'weight' => 'required|numeric',
            'height' => 'required|numeric',
            'blood_pressure' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $healthRecord->update($validatedData);

        return redirect()->route('health-records.show', $healthRecord)
                         ->with('success', 'Health record updated successfully.');
    }

    /**
     * Remove the specified health record from storage.
     *
     * @param  \App\Models\HealthRecord  $healthRecord
     * @return \Illuminate\Http\Response
     */
    public function destroy(HealthRecord $healthRecord)
    {
        $healthRecord->delete();

        return redirect()->route('health-records.index')
                         ->with('success', 'Health record deleted successfully.');
    }
}