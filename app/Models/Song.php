<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Song extends Model
{
    use HasFactory;

    protected $fillable = [
        'album_id',
        'nome',
        'duracao_segundos',
        'numero_faixa',
        'arquivo_mp3',
    ];

    protected $appends = ['duracao_formatada'];
    
    protected function duracaoFormatada(): Attribute
    {
        return Attribute::make(
            get: function () {
                $segundos = (int) ($this->duracao_segundos ?? 0);
                $min = floor($segundos / 60);
                $sec = $segundos % 60;
                return sprintf('%02d:%02d', $min, $sec);
            }
        );
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    public function playlists(): BelongsToMany
    {
        return $this->belongsToMany(Playlist::class, 'playlist_song')->withTimestamps();
    }
}
