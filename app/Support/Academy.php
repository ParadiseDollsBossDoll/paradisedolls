<?php

namespace App\Support;

use App\Models\User;

class Academy
{
    public static function availableTo(?User $user): bool
    {
        return config('academy.published') || app()->environment(['local', 'testing']) || $user?->isAdmin();
    }
}
