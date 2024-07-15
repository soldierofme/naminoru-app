<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function show()
    {
        $currentDate = now()->format('Y/m/d');
        $familyData = [
            ['name' => 'ようこ', 'initials' => 'よ'],
            ['name' => 'パパ', 'initials' => 'パ'],
            ['name' => 'とうこ', 'initials' => 'と'],
            ['name' => 'おじいちゃん', 'initials' => 'お'],
        ];
        return view('dashboard', compact('currentDate', 'familyData'));
    }
}