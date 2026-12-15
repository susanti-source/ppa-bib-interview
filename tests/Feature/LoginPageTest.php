<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_shows_ppa_identity_and_accessible_login_controls(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('PT PUTRA PERKASA ABADI')
            ->assertSee('Site BIB')
            ->assertSee('Selamat Datang')
            ->assertSee('Masuk ke Akun Anda')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="remember"', false)
            ->assertSee('id="togglePassword"', false)
            ->assertSee('Tampilkan password');
    }

    public function test_login_page_still_reports_invalid_credentials(): void
    {
        $this->followingRedirects()->from(route('login'))->post(route('login.submit'), [
            'email' => 'admin@example.test',
            'password' => 'incorrect-password',
        ])->assertOk()
            ->assertSee('Email atau password yang Anda masukkan salah.');
    }

    public function test_successful_login_still_redirects_to_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => bcrypt('password123'),
        ]);

        $this->post(route('login.submit'), [
            'email' => $user->email,
            'password' => 'password123',
            'remember' => 'on',
        ])->assertRedirect('/dashboard')
            ->assertSessionHasNoErrors();

        $this->assertAuthenticatedAs($user);
    }
}
