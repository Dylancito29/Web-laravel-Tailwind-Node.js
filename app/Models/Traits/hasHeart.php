<?php


namespace App\Models\Traits;

use App\Models\Heart;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait hasHeart
{
    // Aquí pondremos la magia...
    public function hearts(): MorphMany
    {
        return $this->morphMany(Heart::class, 'heartable');
    }

    public function isHearted()
    {
        if ($this->relationLoaded('hearts')) {
            return $this->hearts->isNotEmpty();
        }
        return $this->hearts()->where('user_id', 20)->exists();
    }
}
