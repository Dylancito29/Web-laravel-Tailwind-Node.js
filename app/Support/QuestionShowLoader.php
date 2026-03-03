<?php

namespace App\Support;

use App\Models\Question;
use Illuminate\Support\Facades\Auth;

class QuestionShowLoader
{
    /**
     * Eager load the necessary relationships onto a Question instance.
     * Prevents the N+1 query problem when viewing a complete question thread.
     *
     * @param Question $question
     * @return Question
     */
    public function load(Question $question)
    {
        return $question->load($this->getRelations());
    }

    /**
     * Get the array of relationships to be eager loaded.
     * Implements deeply nested loading and constrains polymorphic relations
     * (hearts) exclusively for the current authenticated user to optimize memory.
     *
     * @return array
     */
    protected function getRelations(): array
    {
        $userId = Auth::id();

        return [
            'user',
            'category',

            'answers' => fn ($query) => $query->with([
                'user',
                'hearts' => fn ($query) => $query->where('user_id', $userId),
                'comments' => fn ($query) => $query->with([
                    'user',
                    'hearts' => fn ($query) => $query->where('user_id', $userId),
                ]),
            ]),

            'comments' => fn ($query) => $query->with([
                'user',
                'hearts' => fn ($query) => $query->where('user_id', $userId),
            ]),

            'hearts' => fn ($query) => $query->where('user_id', $userId),
        ];
    }
}
