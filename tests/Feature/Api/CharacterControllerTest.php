<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Models\Character;
use Illuminate\Foundation\Testing\RefreshDatabase;

final class CharacterControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_character_list(): void
    {
        Character::factory()
            ->count(5)
            ->create();

        $response = $this->getJson(
            '/api/characters'
        );

        $response
            ->assertOk()
            ->assertJsonStructure([
                'data',
                'links',
                'meta',
            ]);
    }

    public function test_can_search_character(): void
    {
        Character::factory()->create([
            'name' => 'Mickey Mouse',
        ]);

        Character::factory()->create([
            'name' => 'Donald Duck',
        ]);

        $response = $this->getJson(
            '/api/characters?search=Mickey'
        );

        $response
            ->assertOk()
            ->assertJsonCount(
                1,
                'data'
            );
    }

    public function test_can_paginate(): void
    {
        Character::factory()
            ->count(30)
            ->create();

        $response = $this->getJson(
            '/api/characters?per_page=10'
        );

        $response
            ->assertOk()
            ->assertJsonCount(
                10,
                'data'
            );
    }
}
