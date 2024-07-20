<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DummyFamilyHealthData extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_member',
        'date',
        'steps',
        'weight',
        'height',
        'bmi',
        'sleep_hours',
        'heart_rate',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}
