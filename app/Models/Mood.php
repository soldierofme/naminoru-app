<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mood extends Model
{
    use HasFactory;

    protected $fillable = ['mood_code', 'mood_date', 'family_member_id'];

    public function familyMember()
    {
        return $this->belongsTo(FamilyMember::class);
    }

}
