<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FamilyMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'birth_date',
        'temperature',
        'next_hospital_visit',
        'weight_height_bmi',
        'current_medication',
        'past_medication',
        'current_condition',
        'uploaded_files',
        'preventive_care_record',
        'icon',
        'last_name',
        'first_name',
        'last_name_kana',
        'first_name_kana',
        'gender',
        'blood_type',
        'rh_factor',
        'height',
        'weight',
        'bmi',
    ];
    
    protected $dates = ['birth_date', 'next_hospital_visit'];

    public function medications()
    {
        return $this->belongsToMany(Medication::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
    public function hospitalAppointments()
    {
        return $this->hasMany(HospitalAppointment::class);
    }
    public function mood()
    {
        return $this->hasMany(Mood::class);
    }
}
