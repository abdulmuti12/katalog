<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Login dengan email dan password benar.
     */
    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('equipment.index'));

        $this->assertAuthenticatedAs($user);
    }

    /**
     * Login dengan password salah ditolak.
     */
    public function test_user_cannot_login_with_invalid_password(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    /**
     * Email dan password wajib diisi.
     */
    public function test_email_and_password_are_required(): void
    {
        $response = $this->post('/login', []);

        $response->assertSessionHasErrors([
            'email',
            'password',
        ]);

        $this->assertGuest();
    }

    /**
     * Format email tidak valid ditolak.
     */
    public function test_invalid_email_format_is_rejected(): void
    {
        $response = $this->post('/login', [
            'email' => 'invalid-email',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    /**
     * User yang belum login diarahkan ke halaman login
     * ketika mengakses halaman equipment.
     */
    public function test_guest_is_redirected_to_login_when_accessing_equipment(): void
    {
        $response = $this->get('/equipment');

        $response->assertRedirect(route('login'));

        $this->assertGuest();
    }

    /**
     * User yang sudah login tidak dapat membuka halaman login.
     */
    public function test_authenticated_user_cannot_access_login_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/login');

        $response->assertRedirect('/');
    }

    /**
     * Logout berhasil dan session dihapus.
     */
    public function test_user_can_logout_and_session_is_invalidated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->withSession([
                'test_marker' => 'session-before-logout',
            ])
            ->post('/logout');

        $response->assertRedirect(route('login'));

        $this->assertGuest();

        $response->assertSessionMissing('test_marker');
    }

    /**
     * Setelah logout, halaman equipment tidak dapat diakses.
     */
    public function test_user_cannot_access_equipment_after_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $logoutResponse = $this->post('/logout');

        $logoutResponse->assertRedirect(route('login'));

        $this->assertGuest();

        $response = $this->get('/equipment');

        $response->assertRedirect(route('login'));
    }

    /**
     * Login dibatasi maksimal 10 percobaan per menit.
     */
    public function test_login_is_throttled_after_maximum_attempts(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        // 10 percobaan login dengan password salah.
        for ($i = 0; $i < 10; $i++) {
            $response = $this->post('/login', [
                'email' => 'admin@example.com',
                'password' => 'wrongpassword',
            ]);

            $response->assertRedirect();
        }

        // Percobaan ke-11 harus ditolak oleh throttle.
        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(429);

        $this->assertGuest();
    }
}
