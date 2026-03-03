<?php


namespace App\Models\Traits;

use App\Models\Heart;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait hasHeart
{
    /**
     * Get all of the polymorphic hearts for this model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function hearts(): MorphMany
    {
        return $this->morphMany(Heart::class, 'heartable');
    }

    /**
     * Determine if the model is "hearted" (liked) by the current authenticated user.
     *
     * @return bool
     */
    public function isHearted()
    {
        if ($this->relationLoaded('hearts')) {
            return $this->hearts->isNotEmpty();
        }

        return $this->hearts()->where('user_id', auth()->id())->exists();
    }
}
