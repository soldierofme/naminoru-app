<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserHealthData extends Model
{
    protected $fillable = [
        // 必要なフィールドを定義
        'user_id',
        // 他のフィールド
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
