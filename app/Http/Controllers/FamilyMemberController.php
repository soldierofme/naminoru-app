<?php

namespace App\Http\Controllers;

use App\Models\FamilyMember;
use App\Models\Medication;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class FamilyMemberController extends Controller
{
    /**
     * 家族メンバー一覧を表示
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $familyMembers = FamilyMember::with('medications')->get();
        $medications = Medication::all();
        return view('family.index', compact('familyMembers', 'medications'));
    }

    /**
     * 新規家族メンバー作成フォームを表示
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $medications = Medication::all();
        return view('family.create', compact('medications'));
    }

    /**
     * 新規家族メンバーを保存
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'birth_date' => 'nullable|date',
            'temperature' => 'nullable|numeric',
            'next_hospital_visit' => 'nullable|date',
            'weight_height_bmi' => 'nullable|string',
            'current_condition' => 'nullable|string',
            'uploaded_files' => 'nullable|string',
            'preventive_care_record' => 'nullable|string',
            'medications' => 'array|nullable',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('icon')) {
            $iconPath = $request->file('icon')->store('family-icons', 'public');
            $validatedData['icon'] = $iconPath;
        }

        $familyMember = FamilyMember::create($validatedData);

        if ($request->has('medications')) {
            $familyMember->medications()->attach($request->medications);
        }

        return redirect()->route('family.index')->with('success', '家族メンバーが追加されました。');
    }

    /**
     * 特定の家族メンバーの詳細を表示
     *
     * @param  \App\Models\FamilyMember  $familyMember
     * @return \Illuminate\View\View
     */
    public function show(FamilyMember $familyMember)
    {
        return view('family.show', compact('familyMember'));
    }

    /**
     * 家族メンバー編集フォームを表示
     *
     * @param  \App\Models\FamilyMember  $familyMember
     * @return \Illuminate\View\View
     */
    public function edit(FamilyMember $familyMember)
    {
        $medications = Medication::all();
        return view('family.edit', compact('familyMember', 'medications'));
    }

    /**
     * 特定の家族メンバーの情報を更新
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\FamilyMember  $familyMember
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, FamilyMember $familyMember)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'birth_date' => 'nullable|date',
            'temperature' => 'nullable|numeric',
            'next_hospital_visit' => 'nullable|date',
            'weight_height_bmi' => 'nullable|string',
            'current_condition' => 'nullable|string',
            'uploaded_files' => 'nullable|string',
            'preventive_care_record' => 'nullable|string',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'medications' => 'array|nullable',
        ]);

        if ($request->hasFile('icon')) {
            if ($familyMember->icon) {
                Storage::disk('public')->delete($familyMember->icon);
            }
            $iconPath = $request->file('icon')->store('family-icons', 'public');
            $validatedData['icon'] = $iconPath;
        }

        $familyMember->update($validatedData);

        $familyMember->medications()->sync($request->medications ?? []);

        return redirect()->route('family.index')->with('success', '家族メンバーが更新されました。');
    }

    /**
     * 特定の家族メンバーを削除
     *
     * @param  \App\Models\FamilyMember  $familyMember
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(FamilyMember $familyMember)
    {
        if ($familyMember->icon) {
            Storage::disk('public')->delete($familyMember->icon);
        }

        $familyMember->medications()->detach();
        $familyMember->delete();

        return redirect()->route('family.index')->with('success', '家族メンバーが削除されました。');
    }
}