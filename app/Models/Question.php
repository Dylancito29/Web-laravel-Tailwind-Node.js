<?php

namespace App\Models;

use App\Models\Traits\hasHeart;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;


class Question extends Model
{
    /** @use HasFactory<\Database\Factories\QuestionFactory> */
    use HasFactory,hasHeart;

    protected $fillable = [
        'title',
        'description',
        'category_id',
        'user_id',
    ];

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

    public static function booted()
    {
        // Hook into the 'deleting' model event to perform cascading deletes
        static::deleting(function ($question) {

                // Delete all hearts (likes) directly associated with this question
                $question->hearts()->delete();

                // Iterate through all comments belonging to this question
                $question->comments()->get()->each(function ($comment) {
                    // Delete hearts associated with the comment, then delete the comment itself
                    $comment->hearts()->delete();
                    $comment->delete();
                });

                // Iterate through all answers belonging to this question
                $question->answers()->get()->each(function ($answer) {
                    // Delete hearts directly associated with the answer
                    $answer->hearts()->delete();

                    // Iterate through all comments on this specific answer
                    $answer->comments()->get()->each(function ($comment) {
                        // Delete hearts associated with the answer's comment, then delete the comment
                        $comment->hearts()->delete();
                        $comment->delete();
                    });

                });

        });

   }



}
