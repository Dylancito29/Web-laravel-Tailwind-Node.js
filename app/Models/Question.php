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

    /**
     * Get the answers associated with the question.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    /**
     * Get the category that owns the question.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the user that authored the question.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all of the question's comments.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function comments()
    {
        return $this->morphMany(Comment::class,'commentable');
    }

    /**
     * Bootstrap the model and its traits.
     * Handles cascading deletes for polymorphic relationships.
     *
     * @return void
     */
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
