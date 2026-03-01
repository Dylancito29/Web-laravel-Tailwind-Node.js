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
}
