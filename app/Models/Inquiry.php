<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inquiry extends Model
{
    protected $guarded = ['id'];

    public const TYPES = ['course' => 'Course', 'study_abroad' => 'Study abroad', 'consultation' => 'Consultation', 'general' => 'General'];

    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'counseling' => 'Counseling', 'interested' => 'Interested', 'converted' => 'Converted', 'closed' => 'Closed'];

    protected function casts(): array
    {
        return ['preferred_date' => 'date', 'consented_at' => 'datetime'];
    }

    public function counselor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function followUps(): HasMany
    {
        return $this->hasMany(FollowUp::class)->latest();
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
