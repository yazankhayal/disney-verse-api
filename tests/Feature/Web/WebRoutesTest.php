<?php

namespace Tests\Feature\Web;

use Tests\TestCase;

final class WebRoutesTest extends TestCase
{
    public function test_root_route_is_disabled(): void
    {
        $response = $this->get('/');

        $response
            ->assertStatus(404)
            ->assertJson([
                'message' =>
                    'Web routes are disabled. Use API endpoints only.'
            ]);
    }
}
