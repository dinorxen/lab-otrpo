<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_verification_routes_are_unavailable(): void
    {
        $user = User::factory()->unverified()->create();
        $this->actingAs($user);

        $this->get('/verify-email')->assertNotFound();
        $this->get("/verify-email/{$user->id}/hash")->assertNotFound();
        $this->post('/email/verification-notification')->assertNotFound();
    }
}
