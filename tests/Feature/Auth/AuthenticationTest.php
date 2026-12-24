<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake([
            'www.google.com/recaptcha/api/siteverify*' => Http::response(['success' => true]),
        ]);
    }

    public function test_login_screen_can_be_rendered()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen()
    {
        Mail::fake();
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'account_number' => $user->account_number,
            'password' => 'password',
            'g-recaptcha-response' => 'valid-token',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login/otp');
        $this->get('/login/otp')->assertOk();

        $otp = $user->fresh()->otp_token;
        $response = $this->post('/login/otp', ['token' => $otp]);

        $this->assertAuthenticated();
        $response->assertRedirect(RouteServiceProvider::HOME);
        $this->assertSame('', $user->fresh()->otp_token);
    }

    public function test_users_with_otp_disabled_can_not_authenticate()
    {
        Mail::fake();
        $user = User::factory()->create(['otp_disabled' => true]);

        $response = $this->from('/login')->post('/login', [
            'account_number' => $user->account_number,
            'password' => 'password',
            'g-recaptcha-response' => 'valid-token',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/login');
        $response->assertSessionHas('message', 'You need an online token to complete this transaction. Kindly reach out to support via chat or by email at support@grandisoffshoreheritage.com');
        $response->assertSessionMissing('login.pending_user_id');
        $this->assertSame('', $user->fresh()->otp_token);
        Mail::assertNothingSent();
    }

    public function test_users_can_not_authenticate_with_invalid_password()
    {
        Mail::fake();
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'account_number' => $user->account_number,
            'password' => 'wrong-password',
            'g-recaptcha-response' => 'valid-token',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('e');
        Mail::assertNothingSent();
    }

    public function test_users_can_not_authenticate_with_an_invalid_otp()
    {
        Mail::fake();
        $user = User::factory()->create();

        $this->post('/login', [
            'account_number' => $user->account_number,
            'password' => 'password',
            'g-recaptcha-response' => 'valid-token',
        ]);

        $response = $this->post('/login/otp', ['token' => '000000']);

        $this->assertGuest();
        $response->assertRedirect('/login/otp');
        $response->assertSessionHas('message', 'Invalid OTP Token');
    }

    public function test_admin_users_can_authenticate_without_an_otp()
    {
        Mail::fake();
        $user = User::factory()->create(['is_admin' => true]);

        $response = $this->post('/login', [
            'account_number' => $user->account_number,
            'password' => 'password',
            'g-recaptcha-response' => 'valid-token',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('/admin/users');
        $response->assertSessionMissing('login.pending_user_id');
        $this->assertSame('', $user->fresh()->otp_token);
        Mail::assertNothingSent();
    }
}
