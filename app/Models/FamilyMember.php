<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FamilyMember extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'icon',
        'birth_date',
        'temperature',
        'next_hospital_visit',
        'weight_height_bmi',
        'current_medication',
        'past_medication',
        'current_condition',
        'uploaded_files',
        'preventive_care_record',
        'gender',
        'blood_type',
        'rh_factor',
        'height',
        'weight'
    ];
    
    protected $dates = ['birth_date', 'next_hospital_visit'];
    
}
