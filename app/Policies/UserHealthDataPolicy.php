<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UserHealthData;

class UserHealthDataPolicy
{
    public function view(User $user, UserHealthData $healthData)
    {
        return $user->id === $healthData->user_id;
    }

    public function update(User $user, UserHealthData $healthData)
    {
        return $user->id === $healthData->user_id;
    }

    public function delete(User $user, UserHealthData $healthData)
    {
        return $user->id === $healthData->user_id;
    }
    public function user()
{
    return $this->belongsTo(User::class);
}
}