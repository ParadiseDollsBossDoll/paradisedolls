<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ModelApplication extends Model
{
    public const TERMS_VERSION = '2026-07-03';

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'message',
        'experience_level',
        'social_handle',
        'age_confirmed',
        'terms_accepted_at',
        'terms_version',
        'terms_snapshot',
        'photo_paths',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
            'age_confirmed' => 'boolean',
            'terms_accepted_at' => 'datetime',
            'photo_paths' => 'array',
        ];
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function profile(): HasOne
    {
        return $this->hasOne(ModelProfile::class, 'model_application_id');
    }

    public function referral(): HasOne
    {
        return $this->hasOne(ModelReferral::class, 'model_application_id');
    }

    public function canResendApprovalEmail(): bool
    {
        if ($this->status !== self::STATUS_APPROVED) {
            return false;
        }

        $user = $this->relationLoaded('user')
            ? $this->user
            : $this->user()->select(['id', 'last_login_at'])->first();

        if (! $user || $user->last_login_at) {
            return false;
        }

        $profile = $this->relationLoaded('profile')
            ? $this->profile
            : $this->profile()->select(['id', 'model_application_id', 'information_submitted_at'])->first();

        return ! $profile?->hasInformationForm();
    }

    public function termsVersionLabel(): ?string
    {
        if (! $this->terms_version) {
            return null;
        }

        try {
            return \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $this->terms_version)->format('j F Y');
        } catch (\Throwable) {
            return $this->terms_version;
        }
    }

    public function agreementApplicantName(): string
    {
        $profile = $this->relationLoaded('profile')
            ? $this->profile
            : $this->profile()->select(['id', 'model_application_id', 'legal_name'])->first();

        $legalName = trim((string) ($profile?->legal_name ?? ''));

        return $legalName !== '' ? $legalName : $this->name;
    }
}
