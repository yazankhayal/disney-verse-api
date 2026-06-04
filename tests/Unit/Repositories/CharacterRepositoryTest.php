<?php

namespace Tests\Unit\Repositories;

use Tests\TestCase;
use App\Models\Character;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Repositories\CharacterRepository;

final class CharacterRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private CharacterRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = new CharacterRepository();
    }

    public function test_can_paginate_characters(): void
    {
        Character::factory()
            ->count(25)
            ->create();

        $result = $this->repository->paginate(
            10,
            null
        );

        $this->assertCount(
            10,
            $result->items()
        );
    }

    public function test_can_search_characters(): void
    {
        Character::factory()->create([
            'name' => 'Mickey Mouse'
        ]);

        Character::factory()->create([
            'name' => 'Donald Duck'
        ]);

        $result = $this->repository->paginate(
            20,
            'Mickey'
        );

        $this->assertCount(
            1,
            $result->items()
        );

        $this->assertEquals(
            'Mickey Mouse',
            $result->items()[0]->name
        );
    }
}
