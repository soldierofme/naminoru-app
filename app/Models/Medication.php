<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Medication extends Model
{
    protected $fillable = ['name'];

    public function familyMembers(): BelongsToMany
    {
        return $this->belongsToMany(FamilyMember::class);
    }
}