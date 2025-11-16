<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Resident;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_can_be_displayed()
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Bergabung dengan SIPMAS');
    }

    public function test_user_can_register_with_valid_data()
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Test No. 123',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        // Registration redirects to verify page for OTP
        $response->assertRedirect('/register/verify');
        $response->assertSessionHas('email', 'test@example.com');
    }

    public function test_user_cannot_register_with_duplicate_email()
    {
        $user = User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->post('/register', [
            'name' => 'Test User',
            'username' => 'testuser2',
            'email' => 'existing@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Test No. 123',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_login_page_can_be_displayed()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Login - SIPMAS');
    }

    public function test_user_can_login_with_valid_credentials()
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'user@example.com',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_invalid_credentials()
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'user@example.com',
            'password' => 'wrongpassword',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors();
    }

    public function test_user_can_logout()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/login');
    }
}
