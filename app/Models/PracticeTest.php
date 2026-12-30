<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PracticeTest extends Model
{
    protected $guarded = ['id'];

    public const SECTIONS = ['reading' => 'Reading', 'grammar' => 'Grammar', 'vocabulary' => 'Vocabulary'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('sort')->orderBy('id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class);
    }
}
