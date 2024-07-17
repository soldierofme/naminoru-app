<?php
namespace App\Http\Controllers;

use App\Models\FamilyMember;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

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
    public function edit(FamilyMember $familyMember)
    {
        return view('family.edit', compact('familyMember'));
    }

    public function update(Request $request, FamilyMember $familyMember)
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
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            // 他のフィールドのバリデーションルール
        ]);

        if ($request->hasFile('icon')) {
            // 古いアイコンを削除
            if ($familyMember->icon) {
                Storage::disk('public')->delete($familyMember->icon);
            }
            // 新しいアイコンをアップロード
            $iconPath = $request->file('icon')->store('family-icons', 'public');
            $validatedData['icon'] = $iconPath;
        }

        $familyMember->update($validatedData);

        return redirect()->route('family.index')->with('success', '家族メンバーが更新されました。');
    }

    public function destroy(FamilyMember $familyMember)
    {
        // アイコンを削除
        if ($familyMember->icon) {
            Storage::disk('public')->delete($familyMember->icon);
        }

        $familyMember->delete();

        return redirect()->route('family.index')->with('success', '家族メンバーが削除されました。');
    }
}