<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
    protected $guarded = ['id'];

    public const STAGES = ['inquiry' => 'Inquiry', 'counseling' => 'Counseling', 'documents_pending' => 'Documents pending', 'submitted' => 'Application submitted', 'offer_received' => 'Offer received', 'visa_process' => 'Visa process', 'closed' => 'Closed'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function counselor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'counselor_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }
}
