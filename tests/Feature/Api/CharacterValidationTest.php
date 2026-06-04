<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

final class CharacterValidationTest extends TestCase
{
    public function test_per_page_cannot_exceed_100(): void
    {
        $response = $this->getJson(
            '/api/characters?per_page=999'
        );

        $response->assertStatus(422);
    }

    public function test_search_must_be_string(): void
    {
        $response = $this->getJson(
            '/api/characters?search[]=test'
        );

        $response->assertStatus(422);
    }
}
