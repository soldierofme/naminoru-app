<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class DashboardController extends Controller
{
    public function show()
    {
        $currentDate = now()->format('Y/m/d');
        $familyData = [
            ['name' => 'ようこ', 'initials' => 'よ', 'icon' => 'icon-1'],
            ['name' => 'パパ', 'initials' => 'パ', 'icon' => 'icon-2'],
            ['name' => 'とうこ', 'initials' => 'と', 'icon' => 'icon-3'],
            ['name' => 'おじいちゃん', 'initials' => 'お', 'icon' => 'icon-4'],
        ];
        return view('dashboard', compact('currentDate', 'familyData'));
        $user = auth()->user(); // ログインユーザーの情報を取得
    return view('dashboard', compact('user'));
    }
}