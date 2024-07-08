<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('settings.index', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'cycle_length' => 'required|integer|min:20|max:40',
            'last_period_date' => 'required|date',
        ]);

        $user = Auth::user();
        $user->cycle_length = $request->cycle_length;
        $user->last_period_date = $request->last_period_date;
        $user->save();

        return redirect()->route('dashboard')->with('success', '設定が保存されました。');
    }
}
