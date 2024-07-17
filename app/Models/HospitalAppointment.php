<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalAppointment extends Model
{
    use HasFactory;

    protected $fillable = ['family_member_id', 'hospital_name', 'appointment_date'];
}
