<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'has_consent' => 'boolean'];
    }

    /** A story is public only when it is published AND the student has given permission. */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->where('has_consent', true)->orderBy('sort')->orderBy('id');
    }
}
