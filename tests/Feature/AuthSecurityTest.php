<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_sign_up_creates_a_student(): void
    {
        $this->post('/register', [
            'name' => 'New Student',
            'email' => 'new@univ.test',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ])->assertRedirect();

        $this->assertSame(User::ROLE_STUDENT, User::where('email', 'new@univ.test')->first()->role);
        $this->assertAuthenticated();
    }

    public function test_sign_in_is_blocked_after_5_failed_attempts(): void
    {
        $user = User::factory()->create(['password' => 'right-pass-1']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong-pass']);
        }

        // The 6th attempt is refused, even with the correct password.
        $this->post('/login', ['email' => $user->email, 'password' => 'right-pass-1'])
            ->assertStatus(429);
        $this->assertGuest();
    }

    public function test_security_page_needs_a_login(): void
    {
        $this->get('/account/security')->assertRedirect('/login');
    }
}
