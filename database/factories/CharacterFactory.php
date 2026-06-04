<?php

namespace Database\Factories;

use App\Models\Character;
use Illuminate\Database\Eloquent\Factories\Factory;

class CharacterFactory extends Factory
{
    protected $model = Character::class;

    public function definition(): array
    {
        return [
            'disney_id' => fake()->unique()->numberBetween(
                1,
                999999
            ),

            'name' => fake()->name(),

            'image_url' => fake()->imageUrl(),

            'films' => [],
            'short_films' => [],
            'tv_shows' => [],
            'video_games' => [],
            'park_attractions' => [],
            'allies' => [],
            'enemies' => [],
        ];
    }
}
