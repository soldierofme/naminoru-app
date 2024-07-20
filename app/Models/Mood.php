<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mood extends Model
{
    use HasFactory;

    public function familyMember()
    {
        return $this->belongsTo(FamilyMember::class);
    }

}
