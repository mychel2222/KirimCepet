<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_pages_can_be_rendered(): void
    {
        $this->get(route('login'))
            ->assertStatus(200)
            ->assertSee('Selamat datang kembali.');

        $this->get(route('admin.login'))
            ->assertStatus(200)
            ->assertSee('Masuk ke pusat kendali.');
    }

    public function test_customer_can_login_and_is_redirected_to_customer_dashboard(): void
    {
        $customer = User::factory()->customer()->create([
            'email' => 'pelanggan@example.com',
            'password' => Hash::make('Rahasia123!'),
        ]);

        $previousSessionId = session()->getId();

        $response = $this->post(route('login.attempt'), [
            'email' => 'pelanggan@example.com',
            'password' => 'Rahasia123!',
        ]);

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticatedAs($customer);
        $this->assertNotSame($previousSessionId, session()->getId());
    }

    public function test_admin_can_login_from_main_login_and_is_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@kirimcepat.id',
            'password' => Hash::make('AdminRahasia123!'),
        ]);

        $previousSessionId = session()->getId();

        $response = $this->post(route('login.attempt'), [
            'email' => 'admin@kirimcepat.id',
            'password' => 'AdminRahasia123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertNotSame($previousSessionId, session()->getId());
    }

    public function test_admin_can_login_from_admin_login_page(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@kirimcepat.id',
            'password' => Hash::make('AdminRahasia123!'),
        ]);

        $response = $this->post(route('admin.login.attempt'), [
            'email' => 'admin@kirimcepat.id',
            'password' => 'AdminRahasia123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_customer_cannot_login_through_admin_login_portal(): void
    {
        User::factory()->customer()->create([
            'email' => 'pelanggan@example.com',
            'password' => Hash::make('Rahasia123!'),
        ]);

        $response = $this->from(route('admin.login'))->post(route('admin.login.attempt'), [
            'email' => 'pelanggan@example.com',
            'password' => 'Rahasia123!',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_fails_with_invalid_credentials_and_shows_error(): void
    {
        User::factory()->customer()->create([
            'email' => 'pelanggan@example.com',
            'password' => Hash::make('Rahasia123!'),
        ]);

        $response = $this->from(route('login'))->post(route('login.attempt'), [
            'email' => 'pelanggan@example.com',
            'password' => 'SalahPassword',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_validates_email_and_password_fields(): void
    {
        $response = $this->from(route('login'))->post(route('login.attempt'), [
            'email' => '',
            'password' => '',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }
}
