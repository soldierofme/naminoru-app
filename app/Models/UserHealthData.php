<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserHealthData extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'date', 'mood', 'energy_level', 'pain_level', 'notes'
    ];
}
