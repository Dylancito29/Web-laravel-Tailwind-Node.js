<?php

namespace App\Models;

use App\Models\Traits\hasHeart;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    /** @use HasFactory<\Database\Factories\CommentFactory> */
    use HasFactory,hasHeart;

    protected $fillable = [
        'content',
        'user_id',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    /**
     * Polymorphic relation: "A Comment can receive many Hearts".
     *
     * Analogy: Again, the Comment is plugging into the 'heartable' polymorphic interface.
     * With just one extra line of code, this model now knows how to fetch all its likes
     * without creating a specific 'comment_hearts' pivot table. It's code recycling at its best!
     */

}


