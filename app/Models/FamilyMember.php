<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FamilyMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'last_name',
        'first_name',
        'last_name_kana',
        'first_name_kana',
        'birth_date',
        'gender',
        'blood_type',
        'rh_factor',
        'height',
        'weight',
        'next_hospital_visit',
        'current_medication',
        'past_medication',
        'current_condition',
        'preventive_care_record',
        'icon',
        'name',
    ];

    protected $dates = ['birth_date', 'next_hospital_visit'];

    protected $casts = [
        'height' => 'float',
        'weight' => 'float',
    ];

    // BMIを動的に計算するアクセサ
    public function getBmiAttribute()
    {
        if ($this->height && $this->weight) {
            $heightInMeters = $this->height / 100;
            return round($this->weight / ($heightInMeters * $heightInMeters), 2);
        }
        return null;
    }

    // フルネームを返すアクセサ
    public function getNameAttribute()
    {
        return $this->last_name . ' ' . $this->first_name;
    }

    // 年齢を計算するアクセサ
    public function getAgeAttribute()
    {
        return $this->birth_date ? $this->birth_date->age : null;
    }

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

    public function familyHealthData()
    {
        return $this->hasMany(FamilyHealthData::class);
    }
}