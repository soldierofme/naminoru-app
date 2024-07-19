<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FamilyMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'icon', 'birth_date', 'temperature', 'bmi', 'is_sleep_deprived', 'heatstroke_risk', 
        'hospital_reservation_date', 'hospital_name', 'health_checkup_date', 'recent_hospital_appointment',
    ];

    public function hospitalAppointments()
    {
        return $this->hasMany(HospitalAppointment::class);
    }
}
