<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\PasswordResetToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\ResetPasswordMail;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_page_can_be_displayed()
    {
        $response = $this->get('/forgot-password');
        
        $response->assertStatus(200);
        $response->assertSee('Reset Password');
        $response->assertSee('SIPMAS');
    }

    public function test_user_can_request_password_reset()
    {
        Mail::fake();
        $user = User::factory()->create(['email' => 'test@example.com']);

        $response = $this->post('/forgot-password/email', [
            'email' => 'test@example.com',
        ]);

        $response->assertRedirect('/forgot-password/verify');
        $response->assertSessionHas('reset_email', 'test@example.com');
        
        Mail::assertSent(ResetPasswordMail::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
        
        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => 'test@example.com',
        ]);
    }

    public function test_password_reset_request_fails_with_invalid_email()
    {
        $response = $this->post('/forgot-password/email', [
            'email' => 'nonexistent@example.com',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => 'nonexistent@example.com',
        ]);
    }

    public function test_user_can_verify_valid_otp_code()
    {
        $user = User::factory()->create(['email' => 'test@example.com']);
        $code = '123456';
        
        PasswordResetToken::create([
            'email' => 'test@example.com',
            'token' => Hash::make($code),
            'created_at' => now(),
        ]);

        $response = $this->withSession(['reset_email' => 'test@example.com'])
            ->post('/forgot-password/verify-code', [
                'code' => $code,
            ]);

        $response->assertRedirect('/forgot-password/reset');
        $response->assertSessionHas('verified', true);
    }

    public function test_user_cannot_verify_invalid_otp_code()
    {
        $user = User::factory()->create(['email' => 'test@example.com']);
        
        PasswordResetToken::create([
            'email' => 'test@example.com',
            'token' => Hash::make('123456'),
            'created_at' => now(),
        ]);

        $response = $this->withSession(['reset_email' => 'test@example.com'])
            ->post('/forgot-password/verify-code', [
                'code' => '999999',
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('code');
    }

    public function test_expired_otp_code_cannot_be_verified()
    {
        $user = User::factory()->create(['email' => 'test@example.com']);
        $code = '123456';
        
        PasswordResetToken::create([
            'email' => 'test@example.com',
            'token' => Hash::make($code),
            'created_at' => now()->subMinutes(11), // Expired (>10 minutes)
        ]);

        $response = $this->withSession(['reset_email' => 'test@example.com'])
            ->post('/forgot-password/verify-code', [
                'code' => $code,
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('code');
    }

    public function test_user_can_reset_password_with_valid_session()
    {
        $user = User::factory()->create(['email' => 'test@example.com']);
        
        PasswordResetToken::create([
            'email' => 'test@example.com',
            'token' => Hash::make('123456'),
            'created_at' => now(),
        ]);

        $response = $this->withSession([
            'reset_email' => 'test@example.com',
            'verified' => true,
        ])->post('/forgot-password/update', [
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('success');
        
        $user->refresh();
        $this->assertTrue(Hash::check('NewPassword123!', $user->password));
        
        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => 'test@example.com',
        ]);
    }

    public function test_user_cannot_reset_password_without_verification()
    {
        $user = User::factory()->create(['email' => 'test@example.com']);

        $response = $this->withSession([
            'reset_email' => 'test@example.com',
            'verified' => false,
        ])->post('/forgot-password/update', [
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ]);

        $response->assertRedirect('/forgot-password');
    }

    public function test_user_can_resend_otp_code()
    {
        Mail::fake();
        $user = User::factory()->create(['email' => 'test@example.com']);

        $response = $this->withSession(['reset_email' => 'test@example.com'])
            ->post('/forgot-password/resend');

        $response->assertRedirect('/forgot-password/verify');
        
        Mail::assertSent(ResetPasswordMail::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
    }
}
