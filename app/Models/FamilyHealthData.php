<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FamilyHealthData extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_member_id',
        'weight',
        'systolic_pressure',
        'diastolic_pressure',
        'steps',
        'sleep_duration',
        'menstrual_cycle_start',
        'date',
        'name',

    ];


    public function familyMember()
    {
        return $this->belongsTo(FamilyMember::class);
    }
}