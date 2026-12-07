<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SocialAuthTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_and_register_pages_show_google_and_facebook_links()
    {
        $this->get('/login')
            ->assertStatus(200)
            ->assertSee(route('oauth.redirect', ['provider' => 'google', 'origin' => 'login']), false)
            ->assertSee(route('oauth.redirect', ['provider' => 'facebook', 'origin' => 'login']), false);

        $this->get('/register')
            ->assertStatus(200)
            ->assertSee(route('oauth.redirect', ['provider' => 'google', 'origin' => 'register']), false)
            ->assertSee(route('oauth.redirect', ['provider' => 'facebook', 'origin' => 'register']), false);
    }

    public function test_missing_oauth_credentials_redirects_back_to_origin_with_error()
    {
        Config::set('services.google', ['client_id' => '', 'client_secret' => '', 'redirect' => '']);
        Config::set('services.facebook', ['client_id' => '', 'client_secret' => '', 'redirect' => '']);

        $this->get('/auth/google/redirect?origin=login')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->get('/auth/facebook/redirect?origin=register')
            ->assertRedirect(route('register'))
            ->assertSessionHas('error');
    }

    public function test_google_and_facebook_redirect_to_provider_oauth_screen()
    {
        Config::set('services.google', [
            'client_id' => 'test-google-id',
            'client_secret' => 'test-google-secret',
            'redirect' => 'http://127.0.0.1:8000/auth/google/callback',
        ]);

        $googleRes = $this->get('/auth/google/redirect?origin=login');
        $googleLocation = $googleRes->headers->get('Location');
        $googleRes->assertRedirect();
        $this->assertStringStartsWith('https://accounts.google.com/o/oauth2/v2/auth?', $googleLocation);
        $this->assertStringContainsString('client_id=test-google-id', $googleLocation);
        $this->assertStringContainsString('prompt=select_account', $googleLocation);

        Config::set('services.facebook', [
            'client_id' => 'test-fb-id',
            'client_secret' => 'test-fb-secret',
            'redirect' => 'http://127.0.0.1:8000/auth/facebook/callback',
        ]);

        $fbRes = $this->get('/auth/facebook/redirect?origin=register');
        $fbLocation = $fbRes->headers->get('Location');
        $fbRes->assertRedirect();
        $this->assertStringStartsWith('https://www.facebook.com/v19.0/dialog/oauth?', $fbLocation);
        $this->assertStringContainsString('client_id=test-fb-id', $fbLocation);
    }

    public function test_google_callback_creates_user_and_logs_in_existing_user()
    {
        Config::set('services.google', [
            'client_id' => 'test-google-id',
            'client_secret' => 'test-google-secret',
            'redirect' => 'http://127.0.0.1:8000/auth/google/callback',
        ]);

        $email = 'google_user_' . uniqid() . '@gmail.com';

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'g-token-123'], 200),
            'https://www.googleapis.com/oauth2/v3/userinfo*' => Http::response([
                'name' => 'Google Shopkeeper',
                'email' => $email,
            ], 200),
        ]);

        $this->withSession([
            'oauth_state' => 'valid-state-123',
            'oauth_provider' => 'google',
            'oauth_origin' => 'register',
        ])->get('/auth/google/callback?state=valid-state-123&code=auth-code-1')
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => $email,
            'name' => 'Google Shopkeeper',
            'provider' => 'google',
            'role' => 'staff',
        ]);

        $this->post('/logout');
        $this->assertGuest();

        // Second login with same email logs into existing account without duplicating
        $this->withSession([
            'oauth_state' => 'valid-state-456',
            'oauth_provider' => 'google',
            'oauth_origin' => 'login',
        ])->get('/auth/google/callback?state=valid-state-456&code=auth-code-2')
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertSame(1, User::where('email', $email)->count());
    }

    public function test_facebook_callback_logs_in_user_and_rejects_invalid_state()
    {
        Config::set('services.facebook', [
            'client_id' => 'test-fb-id',
            'client_secret' => 'test-fb-secret',
            'redirect' => 'http://127.0.0.1:8000/auth/facebook/callback',
        ]);

        $existing = User::create([
            'name' => 'Existing Owner',
            'email' => 'fb_owner_' . uniqid() . '@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'provider' => 'local',
        ]);

        Http::fake([
            'https://graph.facebook.com/v19.0/oauth/access_token' => Http::response(['access_token' => 'fb-token-999'], 200),
            'https://graph.facebook.com/me*' => Http::response([
                'id' => '123456',
                'name' => 'Existing Owner FB',
                'email' => $existing->email,
            ], 200),
        ]);

        // Invalid state should be rejected
        $this->withSession([
            'oauth_state' => 'expected-state',
            'oauth_provider' => 'facebook',
            'oauth_origin' => 'login',
        ])->get('/auth/facebook/callback?state=wrong-state&code=fb-code')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');
        $this->assertGuest();

        // Valid state logs in and preserves existing role
        $this->withSession([
            'oauth_state' => 'expected-state',
            'oauth_provider' => 'facebook',
            'oauth_origin' => 'login',
        ])->get('/auth/facebook/callback?state=expected-state&code=fb-code')
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($existing);
    }
}
