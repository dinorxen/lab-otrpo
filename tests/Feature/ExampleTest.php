<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_home_redirects_to_country_list(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('countries.index'));
    }

    public function test_the_old_dashboard_address_redirects_to_the_catalog(): void
    {
        $this->get('/dashboard')->assertRedirect(route('countries.index'));
    }
}
