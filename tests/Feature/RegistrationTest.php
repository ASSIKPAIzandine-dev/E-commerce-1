<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_new_user_is_registered_and_logged_in(): void
    {
        $response = $this->post('/inscription', [
            'name' => 'Awa Kponvi',
            'email' => 'awa@example.com',
            'phone' => '+228 90 00 00 00',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('account.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'awa@example.com']);
    }

    public function test_an_existing_email_is_redirected_to_login_instead_of_being_registered_again(): void
    {
        User::factory()->create(['email' => 'awa@example.com']);

        $response = $this->post('/inscription', [
            'name' => 'Awa Kponvi',
            'email' => 'awa@example.com',
            'phone' => '+228 90 00 00 00',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHas('status')
            ->assertSessionHasInput('email', 'awa@example.com');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_an_existing_email_returns_a_json_redirect_for_ajax_registration(): void
    {
        User::factory()->create(['email' => 'awa@example.com']);

        $this->postJson('/inscription', [
            'name' => 'Awa Kponvi',
            'email' => 'awa@example.com',
            'phone' => '+228 90 00 00 00',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
            ->assertOk()
            ->assertJson([
                'success' => false,
                'redirect' => route('login'),
            ]);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_an_authenticated_user_is_redirected_away_from_registration_and_login_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/inscription')->assertRedirect(route('account.index'));
        $this->actingAs($user)->get('/connexion')->assertRedirect(route('account.index'));
    }

    public function test_ajax_login_returns_the_account_redirect(): void
    {
        User::factory()->create([
            'email' => 'awa@example.com',
            'password' => 'password123',
        ]);

        $this->postJson('/connexion', [
            'email' => 'awa@example.com',
            'password' => 'password123',
        ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'redirect' => route('account.index'),
            ]);

        $this->assertAuthenticated();
    }
}
