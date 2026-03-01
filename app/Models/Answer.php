<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    /** @use HasFactory<\Database\Factories\AnswerFactory> */
    use HasFactory;

    protected $fillable = [
        'content',
        'user_id',
    ];

    public function user(){
        return $this->belongsTo(User::class);

    }
    public function comments(){
        return $this->morphMany(Comment::class,'commentable');
    }

    /**
     * Polymorphic relation: "An Answer can receive many Hearts".
     *
     * Analogy: Just like a Question, an Answer can also receive packages
     * from the "Hearts" universal mailbox.
     * When Laravel fetches hearts for an answer, it automatically filters
     * where 'heartable_type' == 'App\Models\Answer' and 'heartable_id' == the answer's ID.
     */
    public function hearts()
    {
        return $this->morphMany(Heart::class, 'heartable');
    }

}
