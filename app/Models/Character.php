<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Character extends Model
{
    use HasFactory;

    protected $fillable = [
        'disney_id',
        'name',
        'image_url',
        'films',
        'short_films',
        'tv_shows',
        'video_games',
        'park_attractions',
        'allies',
        'enemies',
    ];

    protected function casts(): array
    {
        return [
            'films' => 'array',
            'short_films' => 'array',
            'tv_shows' => 'array',
            'video_games' => 'array',
            'park_attractions' => 'array',
            'allies' => 'array',
            'enemies' => 'array',
        ];
    }
}
