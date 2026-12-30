<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $guarded = ['id'];

    public const STATUSES = ['received' => 'Received', 'verified' => 'Verified', 'rejected' => 'Needs replacement'];

    protected function casts(): array
    {
        return ['visible_to_student' => 'boolean'];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
