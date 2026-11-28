<?php

namespace App\Models\Concerns;

use App\Models\Reaction;

trait Reactable
{
    public function reactions()
    {
        return $this->morphMany(Reaction::class, 'reactable');
    }

    // Ajoute likes_count, dislikes_count et my_reaction (1, -1 ou null) en UNE seule requête
    public function scopeWithReactions($query, int $userId)
    {
        return $query
            ->withCount([
                'reactions as likes_count' => fn ($q) => $q->where('value', 1),
                'reactions as dislikes_count' => fn ($q) => $q->where('value', -1),
            ])
            ->withSum(['reactions as my_reaction' => fn ($q) => $q->where('user_id', $userId)], 'value');
    }
}
