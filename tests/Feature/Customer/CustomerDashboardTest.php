<?php

namespace Tests\Feature\Customer;

use App\Models\Shipment;
use App\Models\ShipmentLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_dashboard_displays_own_kpis_and_isolates_other_customers_shipments(): void
    {
        $customer = User::factory()->customer()->create(['name' => 'Rizky Pratama']);
        $otherCustomer = User::factory()->customer()->create(['name' => 'Budi Lain']);

        $activeShipment = Shipment::factory()->create([
            'user_id' => $customer->id,
            'tracking_number' => 'KC20261117000128',
            'recipient_name' => 'Nadia Putri',
            'sender_city' => 'Surabaya',
            'recipient_city' => 'Malang',
            'status' => Shipment::STATUS_DIANTAR,
            'shipping_cost' => 16000,
        ]);

        Shipment::factory()->create([
            'user_id' => $customer->id,
            'tracking_number' => 'KC20261116000127',
            'recipient_name' => 'Budi Santoso',
            'recipient_city' => 'Gresik',
            'status' => Shipment::STATUS_DITERIMA,
            'shipping_cost' => 8000,
        ]);

        Shipment::factory()->create([
            'user_id' => $otherCustomer->id,
            'tracking_number' => 'KC20269999000999',
            'recipient_name' => 'Rahasia Orang Lain',
            'recipient_city' => 'Jember',
            'status' => Shipment::STATUS_TRANSIT,
        ]);

        $response = $this->actingAs($customer)
            ->get(route('customer.dashboard'));

        $response->assertStatus(200)
            ->assertSee('Halo, Rizky. Siap kirim hari ini?')
            ->assertSee('Rizky Pratama')
            ->assertSee($activeShipment->tracking_number)
            ->assertSee('KC20261116000127')
            ->assertDontSee('KC20269999000999')
            ->assertDontSee('Rahasia Orang Lain');
    }

    public function test_customer_can_create_shipment_with_volumetric_and_zone_tariff_calculation(): void
    {
        $customer = User::factory()->customer()->create(['name' => 'Rizky Pratama']);

        $response = $this->actingAs($customer)
            ->post(route('customer.shipments.store'), [
                'sender_name' => 'Rizky Pratama',
                'sender_phone' => '081234567890',
                'sender_address' => 'Jl. Raya Darmo No. 28, Surabaya',
                'recipient_name' => 'Nadia Putri',
                'recipient_phone' => '085723456789',
                'recipient_city' => 'Malang',
                'recipient_address' => 'Jl. Ijen No. 15, Klojen, 65111',
                'actual_weight' => 1.4,
                'length' => 30,
                'width' => 20,
                'height' => 20,
            ]);

        $shipment = Shipment::query()->where('user_id', $customer->id)->first();

        $this->assertNotNull($shipment);
        $response->assertRedirect(route('customer.dashboard', ['track' => $shipment->tracking_number]));

        $this->assertSame('Surabaya', $shipment->sender_city);
        $this->assertSame('Malang', $shipment->recipient_city);
        $this->assertEquals(1.40, (float) $shipment->actual_weight);
        $this->assertEquals(2.00, (float) $shipment->volumetric_weight);
        $this->assertEquals(2.00, (float) $shipment->chargeable_weight);
        $this->assertEquals(16000.00, (float) $shipment->shipping_cost);
        $this->assertSame(Shipment::STATUS_DIBUAT, $shipment->status);

        $this->assertDatabaseHas('shipment_logs', [
            'shipment_id' => $shipment->id,
            'status' => Shipment::STATUS_DIBUAT,
            'location' => 'Surabaya',
            'updated_by' => $customer->id,
        ]);
    }

    public function test_shipment_creation_validates_required_fields_and_east_java_city(): void
    {
        $customer = User::factory()->customer()->create();

        $response = $this->actingAs($customer)
            ->post(route('customer.shipments.store'), [
                'sender_name' => '',
                'recipient_city' => 'Jakarta',
                'actual_weight' => 0,
            ]);

        $response->assertSessionHasErrors([
            'sender_name',
            'sender_phone',
            'sender_address',
            'recipient_name',
            'recipient_phone',
            'recipient_city',
            'recipient_address',
            'actual_weight',
            'length',
            'width',
            'height',
        ]);

        $this->assertDatabaseCount('shipments', 0);
    }

    public function test_customer_can_search_filter_and_track_own_shipment_without_leaking_others(): void
    {
        $customer = User::factory()->customer()->create();
        $otherCustomer = User::factory()->customer()->create();

        $transitShipment = Shipment::factory()->create([
            'user_id' => $customer->id,
            'tracking_number' => 'KC20261117000129',
            'recipient_name' => 'Fajar Hidayat',
            'recipient_city' => 'Jember',
            'status' => Shipment::STATUS_TRANSIT,
        ]);

        ShipmentLog::create([
            'shipment_id' => $transitShipment->id,
            'status' => Shipment::STATUS_DIBUAT,
            'location' => 'Surabaya',
            'description' => 'Dibuat.',
        ]);

        Shipment::factory()->create([
            'user_id' => $customer->id,
            'tracking_number' => 'KC20261118000132',
            'recipient_name' => 'Dimas Saputra',
            'recipient_city' => 'Sidoarjo',
            'status' => Shipment::STATUS_DIBUAT,
        ]);

        $otherShipment = Shipment::factory()->create([
            'user_id' => $otherCustomer->id,
            'tracking_number' => 'KC20269999000888',
            'recipient_name' => 'Bukan Milikku',
            'status' => Shipment::STATUS_DIANTAR,
        ]);

        // Filter by status TRANSIT
        $this->actingAs($customer)
            ->get(route('customer.dashboard', ['status' => Shipment::STATUS_TRANSIT]))
            ->assertStatus(200)
            ->assertViewHas('shipments', function ($shipments): bool {
                return $shipments->count() === 1
                    && $shipments->first()->tracking_number === 'KC20261117000129';
            });

        // Search by tracking number
        $this->actingAs($customer)
            ->get(route('customer.dashboard', ['search' => '000132']))
            ->assertStatus(200)
            ->assertViewHas('shipments', function ($shipments): bool {
                return $shipments->count() === 1
                    && $shipments->first()->tracking_number === 'KC20261118000132';
            });

        // Explicitly select own shipment for timeline
        $this->actingAs($customer)
            ->get(route('customer.dashboard', ['track' => 'KC20261117000129']))
            ->assertStatus(200)
            ->assertViewHas('trackedShipment', fn ($tracked): bool => $tracked?->tracking_number === 'KC20261117000129');

        // Attempt to track another customer's shipment via query parameter
        $this->actingAs($customer)
            ->get(route('customer.dashboard', ['track' => $otherShipment->tracking_number]))
            ->assertStatus(200)
            ->assertDontSee($otherShipment->tracking_number)
            ->assertDontSee('Bukan Milikku');
    }

    public function test_guest_and_admin_cannot_create_customer_shipment(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'sender_name' => 'Admin',
            'sender_phone' => '081234567890',
            'sender_address' => 'Surabaya',
            'recipient_name' => 'Penerima',
            'recipient_phone' => '085712345678',
            'recipient_city' => 'Malang',
            'recipient_address' => 'Malang',
            'actual_weight' => 1,
            'length' => 10,
            'width' => 10,
            'height' => 10,
        ];

        $this->post(route('customer.shipments.store'), $payload)
            ->assertRedirect(route('login'));

        $this->actingAs($admin)
            ->post(route('customer.shipments.store'), $payload)
            ->assertForbidden();

        $this->assertDatabaseCount('shipments', 0);
    }
}
