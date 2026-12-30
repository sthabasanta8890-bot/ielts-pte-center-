<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['options' => 'array'];
    }

    public function practiceTest(): BelongsTo
    {
        return $this->belongsTo(PracticeTest::class);
    }

    public function isCorrect(?string $given): bool
    {
        $normalise = fn (?string $v) => mb_strtolower(trim(preg_replace('/\s+/u', ' ', (string) $v)));

        // Short answers may list alternatives separated by "|".
        $accepted = $this->kind === 'short' ? explode('|', $this->answer) : [$this->answer];

        return $normalise($given) !== '' && in_array($normalise($given), array_map($normalise, $accepted), true);
    }
}
