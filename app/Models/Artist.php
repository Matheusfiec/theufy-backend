<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Artist extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'genero',
        'biografia',
        'foto_url',
    ];

    public function albums(): HasMany
    {
        return $this->hasMany(Album::class);
    }
}
