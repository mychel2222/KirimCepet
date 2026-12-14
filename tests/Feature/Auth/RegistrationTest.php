<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_can_be_rendered_without_role_selector(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Buat akun KirimCepat.');
        $response->assertDontSee('name="role"', false);
    }

    public function test_customer_can_register_and_password_is_hashed(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Rizky Pratama',
            'email' => 'rizky@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'rizky@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame('Rizky Pratama', $user->name);
        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertNotSame('Password123!', $user->password);
        $this->assertTrue(Hash::check('Password123!', $user->password));
    }

    public function test_customer_cannot_register_with_duplicate_email(): void
    {
        User::factory()->customer()->create([
            'email' => 'rizky@example.com',
        ]);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Rizky Lain',
            'email' => 'rizky@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_customer_cannot_assign_admin_role_during_registration(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Hacker Wannabe',
            'email' => 'attacker@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => User::ROLE_ADMIN,
        ]);

        $response->assertRedirect(route('customer.dashboard'));

        $user = User::where('email', 'attacker@example.com')->firstOrFail();

        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertFalse($user->isAdmin());
    }

    public function test_user_model_protects_role_from_mass_assignment(): void
    {
        $user = User::create([
            'name' => 'Mass Assign Test',
            'email' => 'mass@example.com',
            'password' => 'Password123!',
            'role' => User::ROLE_ADMIN,
        ]);

        $user->refresh();

        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
    }

    public function test_registration_validates_required_fields_and_password_confirmation(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertGuest();
    }
}
