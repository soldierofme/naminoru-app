<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_path',
        'file_name',
        'document_type'
    ];

    public function familyMember()
    {
        return $this->belongsTo(FamilyMember::class);
    }
}