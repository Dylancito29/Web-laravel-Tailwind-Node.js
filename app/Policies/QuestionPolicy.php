<?php

namespace App\Policies;

use App\Models\Question;
use App\Models\User;
use Livewire\Volt\Exceptions\ReturnNewClassExecutionEndingException;

class QuestionPolicy
{
    /**
     * Determine whether the user can delete the question.
     *
     * @param User $user
     * @param Question $question
     * @return bool
     */
    public function delete(User $user, Question $question)
    {
        return $user->id === $question->user_id;
    }

    /**
     * Determine whether the user can update the question.
     * Business Rule: Only the owner can update it, AND only if no one has
     * answered or commented on it yet (prevents changing context after interactions).
     *
     * @param User $user
     * @param Question $question
     * @return bool
     */
    public function update(User $user, Question $question)
    {
        $isOwner = $user->id === $question->user_id;
        $isEmpty = $question->answers()->count() === 0 && $question->comments()->count() === 0;

        return $isOwner && $isEmpty;
    }
}
