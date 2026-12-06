<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    protected $table = 'media';

   protected $fillable = [
    'title',
    'genre',
    'rating',
    'aura',
    'episodes',
    'synopsis',
    'thumbnail',
];
    protected function casts(): array
    {
        return [
            'rating' => 'float',
            'episodes' => 'integer',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
                    ->withTimestamps();
    }
}
