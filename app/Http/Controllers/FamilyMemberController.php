<?php

namespace App\Http\Controllers;

use App\Models\FamilyMember;
use App\Models\HospitalAppointment;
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
        $familyMembers = FamilyMember::with('medications', 'documents', 'hospitalAppointments')->get();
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
            'weight' => 'nullable|numeric',  // 体重のバリデーション
            'height' => 'nullable|numeric',  // 身長のバリデーション
            'bmi' => 'nullable|numeric',     // BMIのバリデーション
            'current_condition' => 'nullable|string',
            'uploaded_files' => 'nullable|string',
            'preventive_care_record' => 'nullable|string',
            'medications' => 'array|nullable',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'documents.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'document_types.*' => 'nullable|string',
            'hospital_names.*' => 'nullable|string',
            'hospital_dates.*' => 'nullable|date',
        ]);

        if ($request->hasFile('icon')) {
            $iconPath = $request->file('icon')->store('family-icons', 'public');
            $validatedData['icon'] = $iconPath;
        }

        // BMIの計算
        if (!empty($validatedData['height']) && !empty($validatedData['weight'])) {
            $heightInMeters = $validatedData['height'] / 100;
            $validatedData['bmi'] = round($validatedData['weight'] / ($heightInMeters * $heightInMeters), 2);
        }

        $familyMember = FamilyMember::create($validatedData);

        if ($request->has('medications')) {
            $familyMember->medications()->attach($request->medications);
        }

        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $key => $file) {
                $path = $file->store('documents', 'public');
                $fileName = $file->getClientOriginalName();
                $familyMember->documents()->create([
                    'file_path' => $path,
                    'file_name' => $fileName,
                    'document_type' => $request->document_types[$key] ?? 'other',
                ]);
            }
        }

        if ($request->has('hospital_names')) {
            foreach ($request->hospital_names as $key => $hospitalName) {
                if (!empty($hospitalName) && !empty($request->hospital_dates[$key])) {
                    HospitalAppointment::create([
                        'family_member_id' => $familyMember->id,
                        'hospital_name' => $hospitalName,
                        'appointment_date' => $request->hospital_dates[$key],
                    ]);
                }
            }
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
            'weight' => 'nullable|numeric',  // 体重のバリデーション
            'height' => 'nullable|numeric',  // 身長のバリデーション
            'bmi' => 'nullable|numeric',     // BMIのバリデーション
            'current_condition' => 'nullable|string',
            'uploaded_files' => 'nullable|string',
            'preventive_care_record' => 'nullable|string',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'medications' => 'array|nullable',
            'documents.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'document_types.*' => 'nullable|string',
            'hospital_names.*' => 'nullable|string',
            'hospital_dates.*' => 'nullable|date',
        ]);

        if ($request->hasFile('icon')) {
            if ($familyMember->icon) {
                Storage::disk('public')->delete($familyMember->icon);
            }
            $iconPath = $request->file('icon')->store('family-icons', 'public');
            $validatedData['icon'] = $iconPath;
        }

        // BMIの計算
        if (!empty($validatedData['height']) && !empty($validatedData['weight'])) {
            $heightInMeters = $validatedData['height'] / 100;
            $validatedData['bmi'] = round($validatedData['weight'] / ($heightInMeters * $heightInMeters), 2);
        }

        $familyMember->update($validatedData);

        $familyMember->medications()->sync($request->medications ?? []);

        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $key => $file) {
                $path = $file->store('documents', 'public');
                $fileName = $file->getClientOriginalName();
                $familyMember->documents()->create([
                    'file_path' => $path,
                    'file_name' => $fileName,
                    'document_type' => $request->document_types[$key] ?? 'other',
                ]);
            }
        }

        if ($request->has('hospital_names')) {
            $familyMember->hospitalAppointments()->delete(); // 現在の病院予約を削除
            foreach ($request->hospital_names as $key => $hospitalName) {
                if (!empty($hospitalName) && !empty($request->hospital_dates[$key])) {
                    HospitalAppointment::create([
                        'family_member_id' => $familyMember->id,
                        'hospital_name' => $hospitalName,
                        'appointment_date' => $request->hospital_dates[$key],
                    ]);
                }
            }
        }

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
        $familyMember->documents()->delete();
        $familyMember->hospitalAppointments()->delete();
        $familyMember->delete();

        return redirect()->route('family.index')->with('success', '家族メンバーが削除されました。');
    }

    public function share(FamilyMember $familyMember)
    {
        $message = "家族メンバー情報:\n";
        $message .= "名前: {$familyMember->name}\n";
        $message .= "生年月日: {$familyMember->birth_date}\n";
        $message .= "体温: {$familyMember->temperature}°C\n";
        $message .= "病院予約日と病院名:\n";
        foreach ($familyMember->hospitalAppointments as $appointment) {
            $message .= "- {$appointment->hospital_name}: {$appointment->appointment_date}\n";
        }
        $message .= "体重: {$familyMember->weight} kg\n";
        $message .= "身長: {$familyMember->height} cm\n";
        $message .= "BMI: {$familyMember->bmi}\n";
        $message .= "現在の状態: {$familyMember->current_condition}\n";
        $message .= "薬: " . $familyMember->medications->pluck('name')->implode(', ') . "\n";

        $encodedMessage = urlencode($message);
        $lineShareUrl = "https://line.me/R/msg/text/?{$encodedMessage}";

        return redirect($lineShareUrl);
    }
}
