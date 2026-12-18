<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademySubmission extends Model
{
    protected $fillable = ['type', 'name', 'email', 'creator_username', 'whatsapp', 'message', 'privacy_accepted_at'];

    protected function casts(): array
    {
        return ['privacy_accepted_at' => 'datetime', 'reviewed_at' => 'datetime'];
    }
}
