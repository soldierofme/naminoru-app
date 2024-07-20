<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMoodRequest;
use App\Http\Requests\UpdateMoodRequest;
use App\Models\Mood;
use App\Models\FamilyMember;
// for debug
use Illuminate\Support\Facades\Log;

class MoodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
        //
    // }

    /**
     * Show the form for creating a new resource.
     */
    // public function create()
    // {
        //
    // }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMoodRequest $request)
    {
        // for debug
        dd($request->all());

        Log::info('Mood store method called', $request->all());

        try {
            $validatedData = $request->validated();

            $familyMember = FamilyMember::findOrFail($validatedData['family_member_id']);
            $mood = $familyMember->mood()->create([
                'mood_code' => $validatedData['mood_code'],
                'mood_date' => now(),
            ]);

            // for debug
            Log::info('Mood created', ['mood' => $mood]);

            // return redirect()->back()->with('success', '気分が記録されました!');

            return redirect()->route('calendar.index')->with('success', '気分が記録されました!');
        } catch (\Exception $e) {
            Log::error('Mood creation failed', ['error' => $e->getMessage()]);

            // error の場合は元のページへ戻る

            return redirect()->back()->with('error', '気分の記録に失敗しました: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    // public function show(Mood $mood)
    // {
        //
    // }

    /**
     *
     * Show the form for editing the specified resource.
     */
    // public function edit(Mood $mood)
    // {
        //
    // }

    /**
     *
     * Update the specified resource in storage.
     */
    // public function update(UpdateMoodRequest $request, Mood $mood)
    // {
        //
    // }

    /**
     * Remove the specified resource from storage.
     */
    // public function destroy(Mood $mood)
    // {
        //
    // }
}
