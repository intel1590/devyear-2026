<?php

namespace Tests\Feature;

use Tests\TestCase;

class DevYearApiAccessTest extends TestCase
{
    public function test_health_endpoint_is_public(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertJson(['status' => 'ok', 'app' => 'DevYear']);
    }

    public function test_archive_api_requires_bearer_token(): void
    {
        config(['devyear.api_token' => 'test-secret']);

        $this->getJson('/api/dashboard?year=2026')
            ->assertUnauthorized();
    }
}
