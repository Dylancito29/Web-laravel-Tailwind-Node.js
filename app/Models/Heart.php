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
     * Get the parent "heartable" model (Question, Answer, or Comment).
     * 
     * Analogy: This is like reading a package's shipping label. 
     * The `morphTo()` method reads the `heartable_type` column to 
     * figure out the "neighborhood" (Model Class) and the `heartable_id` column 
     * to find the exact "house" (Model Instance). 
     * Example: If the row says 'App\Models\Question' with ID '5', this function
     * automatically queries the 'questions' table to return that specific question instance!
     */
    public function heartable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the user that gave this heart.
     * 
     * Analogy: Think of 'belongsTo' as the sender's signature. 
     * "This specific heart package was sent by User X".
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
