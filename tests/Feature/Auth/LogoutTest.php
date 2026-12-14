<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_customer_can_logout_and_loses_access_to_protected_pages(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer);
        $previousSessionId = session()->getId();

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertNotSame($previousSessionId, session()->getId());

        $this->get(route('customer.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_admin_can_logout_and_loses_access_to_protected_pages(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin);

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_logout_route_only_accepts_post_requests(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)
            ->get('/logout')
            ->assertStatus(405);
    }
}
