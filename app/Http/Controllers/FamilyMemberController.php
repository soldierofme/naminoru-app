<?php
namespace App\Http\Controllers;

use App\Models\FamilyMember;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class FamilyMemberController extends Controller
{
    public function index()
    {
        $familyMembers = FamilyMember::all();
        return view('family.index', compact('familyMembers'));
    }
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'birth_date' => 'nullable|date',
            'temperature' => 'nullable|numeric',
            'next_hospital_visit' => 'nullable|date',
            'weight_height_bmi' => 'nullable|string',
            'current_medication' => 'nullable|string',
            'past_medication' => 'nullable|string',
            'current_condition' => 'nullable|string',
            'uploaded_files' => 'nullable|string',
            'preventive_care_record' => 'nullable|string',
        ]);
    
        FamilyMember::create($validatedData);
    
        return redirect()->route('family.index');
    }
}