<?php

namespace Tests\Feature\Customer;

use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateShipmentTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'sender_name' => 'Eka Pratama',
            'sender_phone' => '081234567890',
            'sender_address' => 'Jl. Basuki Rahmat No. 12, Surabaya',
            'sender_city' => 'Surabaya',
            'recipient_name' => 'Nadia Putri',
            'recipient_phone' => '085723456789',
            'recipient_address' => 'Jl. Ijen No. 15, Malang',
            'recipient_city' => 'Malang',
            'actual_weight' => 1.4,
            'length' => 30,
            'width' => 20,
            'height' => 20,
            'service_type' => 'Reguler',
        ], $overrides);
    }

    public function test_customer_can_render_and_create_shipment(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)
            ->get(route('customer.pengiriman.create'))
            ->assertStatus(200)
            ->assertSee('Buat Pengiriman')
            ->assertSee('Data Pengirim')
            ->assertSee('Data Penerima')
            ->assertSee('Detail Paket')
            ->assertSee('Pilihan Layanan');

        $response = $this->actingAs($customer)
            ->followingRedirects()
            ->post(route('customer.pengiriman.store'), $this->validPayload());

        $shipment = Shipment::query()->first();

        $this->assertNotNull($shipment);
        $response->assertStatus(200)
            ->assertSee('Pengiriman berhasil dibuat!')
            ->assertSee($shipment->tracking_number);
    }

    public function test_shipment_is_saved_with_authenticated_customer_user_id_and_ignores_spoofed_fields(): void
    {
        $customer = User::factory()->customer()->create();
        $otherCustomer = User::factory()->customer()->create();

        $this->actingAs($customer)
            ->post(route('customer.pengiriman.store'), $this->validPayload([
                'user_id' => $otherCustomer->id,
                'status' => Shipment::STATUS_DITERIMA,
                'courier_id' => 999,
                'shipping_cost' => 100,
            ]))
            ->assertRedirect(route('customer.pengiriman.create'));

        $shipment = Shipment::query()->first();

        $this->assertNotNull($shipment);
        $this->assertSame($customer->id, $shipment->user_id);
        $this->assertNull($shipment->courier_id);
        $this->assertSame(Shipment::STATUS_DIBUAT, $shipment->status);
        $this->assertEquals(16000.00, (float) $shipment->shipping_cost);
    }

    public function test_tracking_number_is_generated_automatically_and_uniquely(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)->post(route('customer.pengiriman.store'), $this->validPayload());
        $this->actingAs($customer)->post(route('customer.pengiriman.store'), $this->validPayload());

        $trackingNumbers = Shipment::query()->orderBy('id')->pluck('tracking_number')->all();

        $this->assertCount(2, $trackingNumbers);
        $this->assertNotSame($trackingNumbers[0], $trackingNumbers[1]);
        $this->assertMatchesRegularExpression('/^KC\d{8}\d{6}$/', $trackingNumbers[0]);
        $this->assertMatchesRegularExpression('/^KC\d{8}\d{6}$/', $trackingNumbers[1]);
    }

    public function test_volumetric_weight_is_calculated_correctly(): void
    {
        $customer = User::factory()->customer()->create();

        // (40 * 30 * 25) / 6000 = 5.00 kg
        $this->actingAs($customer)->post(route('customer.pengiriman.store'), $this->validPayload([
            'actual_weight' => 2.5,
            'length' => 40,
            'width' => 30,
            'height' => 25,
        ]));

        $shipment = Shipment::query()->first();

        $this->assertNotNull($shipment);
        $this->assertEquals(5.00, (float) $shipment->volumetric_weight);
    }

    public function test_chargeable_weight_is_ceiled_from_greater_of_actual_and_volumetric_weight(): void
    {
        $customer = User::factory()->customer()->create();

        // actual = 3.2 kg, volumetric = (20 * 20 * 20) / 6000 = 1.33 kg -> ceil(3.2) = 4 kg
        $this->actingAs($customer)->post(route('customer.pengiriman.store'), $this->validPayload([
            'actual_weight' => 3.2,
            'length' => 20,
            'width' => 20,
            'height' => 20,
        ]));

        $first = Shipment::query()->latest('id')->first();
        $this->assertEquals(1.33, (float) $first->volumetric_weight);
        $this->assertEquals(4.00, (float) $first->chargeable_weight);

        // actual = 1.1 kg, volumetric = (30 * 25 * 20) / 6000 = 2.50 kg -> ceil(2.5) = 3 kg
        $this->actingAs($customer)->post(route('customer.pengiriman.store'), $this->validPayload([
            'actual_weight' => 1.1,
            'length' => 30,
            'width' => 25,
            'height' => 20,
        ]));

        $second = Shipment::query()->latest('id')->first();
        $this->assertEquals(2.50, (float) $second->volumetric_weight);
        $this->assertEquals(3.00, (float) $second->chargeable_weight);
    }

    public function test_shipping_cost_matches_selected_service_rate(): void
    {
        $customer = User::factory()->customer()->create();

        // Chargeable weight = ceil(max(2.0, (30*20*20)/6000=2.0)) = 2 kg
        $cases = [
            'Reguler' => 16000.00,
            'Express' => 24000.00,
            'Same Day' => 30000.00,
        ];

        foreach ($cases as $service => $expectedCost) {
            $this->actingAs($customer)->post(route('customer.pengiriman.store'), $this->validPayload([
                'actual_weight' => 2.0,
                'length' => 30,
                'width' => 20,
                'height' => 20,
                'service_type' => $service,
            ]))->assertRedirect(route('customer.pengiriman.create'));

            $shipment = Shipment::query()->latest('id')->first();
            $this->assertSame($service, $shipment->service_type);
            $this->assertEquals($expectedCost, (float) $shipment->shipping_cost);
        }
    }

    public function test_validation_fails_for_incomplete_or_invalid_inputs(): void
    {
        $customer = User::factory()->customer()->create();

        $response = $this->actingAs($customer)
            ->post(route('customer.pengiriman.store'), [
                'sender_name' => '',
                'sender_phone' => 'abc',
                'sender_address' => '',
                'sender_city' => '',
                'recipient_name' => '',
                'recipient_phone' => '123',
                'recipient_address' => '',
                'recipient_city' => '',
                'actual_weight' => 0,
                'length' => -5,
                'width' => 0,
                'height' => 0,
                'service_type' => 'Kilat Khusus',
            ]);

        $response->assertSessionHasErrors([
            'sender_name',
            'sender_phone',
            'sender_address',
            'sender_city',
            'recipient_name',
            'recipient_phone',
            'recipient_address',
            'recipient_city',
            'actual_weight',
            'length',
            'width',
            'height',
            'service_type',
        ]);

        $this->assertDatabaseCount('shipments', 0);
        $this->assertDatabaseCount('shipment_logs', 0);
    }

    public function test_guest_cannot_access_or_submit_create_shipment(): void
    {
        $this->get(route('customer.pengiriman.create'))
            ->assertRedirect(route('login'));

        $this->post(route('customer.pengiriman.store'), $this->validPayload())
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('shipments', 0);
    }

    public function test_admin_cannot_access_or_submit_customer_create_shipment(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('customer.pengiriman.create'))
            ->assertStatus(403);

        $this->actingAs($admin)
            ->post(route('customer.pengiriman.store'), $this->validPayload())
            ->assertStatus(403);

        $this->assertDatabaseCount('shipments', 0);
    }

    public function test_initial_shipment_log_is_created_on_shipment_creation(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)
            ->post(route('customer.pengiriman.store'), $this->validPayload([
                'sender_city' => 'Sidoarjo',
            ]))
            ->assertRedirect(route('customer.pengiriman.create'));

        $shipment = Shipment::query()->first();

        $this->assertNotNull($shipment);
        $this->assertDatabaseHas('shipment_logs', [
            'shipment_id' => $shipment->id,
            'status' => Shipment::STATUS_DIBUAT,
            'location' => 'Sidoarjo',
            'description' => 'Pengiriman berhasil dibuat dan menunggu proses penjemputan.',
            'updated_by' => null,
        ]);
    }
}
