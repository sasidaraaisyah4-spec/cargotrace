<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicCargoMapTest extends TestCase
{
    public function test_landing_page_configures_dashed_cargo_routes(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder([
                "id: 'cargo-routes-layer'",
                "source: 'cargo-routes'",
                "'line-join': 'round'",
                "'line-cap': 'round'",
                "'line-color': ['get', 'color']",
                "'line-dasharray': [4, 3]",
                "worldMap.addSource('cargo-ports'",
            ], false);
    }
}
