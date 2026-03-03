<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Heart extends Model
{
    protected $fillable = [
        'user_id',
        'heartable_id',
        'heartable_type'
    ];

    /**
     * Get the parent heartable model (Question, Answer, or Comment).
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function heartable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the user that gave this heart.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
