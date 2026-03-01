<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;


class Question extends Model
{
    /** @use HasFactory<\Database\Factories\QuestionFactory> */
    use HasFactory;

    public function answers(){
        return $this->hasMany(Answer::class);
    }


    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function user(){
        return $this->belongsTo(User::class);

    }
    public function comments(){
        return $this->morphMany(Comment::class,'commentable');
    }

    /**
     * Polymorphic relation: "A Question can receive many Hearts".
     * 
     * Analogy: Think of 'morphMany' as a universal mailbox. Instead of having a specific mailbox 
     * just for questions (like question_id), this single mailbox ('hearts' table) accepts mail 
     * for Questions, Answers, and Comments. 
     * 
     * The word 'heartable' tells Laravel to look for two columns in the `hearts` table:
     * 1. 'heartable_type' -> It must say "App\Models\Question"
     * 2. 'heartable_id'   -> It must match the ID of this specific question.
     */
    public function hearts()
    {
        return $this->morphMany(Heart::class, 'heartable');
    }



}
