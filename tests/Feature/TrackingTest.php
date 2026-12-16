<?php

namespace Tests\Feature;

use App\Models\Shipment;
use App\Models\ShipmentLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_tracking_index_page_renders(): void
    {
        $response = $this->get(route('tracking.index'));

        $response->assertStatus(200)
            ->assertSee('Lacak Paket Anda')
            ->assertSee(route('tracking.search'), false);
    }

    public function test_public_tracking_search_displays_shipment_details_and_hides_sensitive_fields(): void
    {
        $shipment = Shipment::factory()->create([
            'tracking_number' => 'KC20261216000123',
            'sender_name' => 'Andi Wijaya',
            'sender_phone' => '081234567890',
            'sender_address' => 'Jl. Rahasia Pengirim No. 10',
            'sender_city' => 'Surabaya',
            'recipient_name' => 'Siti Aminah',
            'recipient_phone' => '085711223344',
            'recipient_address' => 'Jl. Rahasia Penerima No. 20',
            'recipient_city' => 'Malang',
            'service_type' => 'Same Day',
            'chargeable_weight' => 2.50,
            'shipping_cost' => 30000,
            'status' => Shipment::STATUS_TRANSIT,
        ]);

        ShipmentLog::factory()->create([
            'shipment_id' => $shipment->id,
            'status' => Shipment::STATUS_DIBUAT,
            'location' => 'Surabaya',
            'description' => 'Pesanan dibuat oleh pengirim.',
        ]);

        ShipmentLog::factory()->create([
            'shipment_id' => $shipment->id,
            'status' => Shipment::STATUS_TRANSIT,
            'location' => 'Hub Sidoarjo',
            'description' => 'Paket sedang dalam perjalanan menuju kota tujuan.',
        ]);

        $response = $this->get(route('tracking.search', [
            'tracking_number' => ' kc20261216000123 ',
        ]));

        $response->assertStatus(200)
            ->assertSee('KC20261216000123')
            ->assertSee('Same Day')
            ->assertSee('2,50 kg')
            ->assertSee('Rp30.000')
            ->assertSee('Andi Wijaya')
            ->assertSee('Surabaya')
            ->assertSee('Siti Aminah')
            ->assertSee('Malang')
            ->assertSee('Hub Sidoarjo')
            ->assertSee('Paket sedang dalam perjalanan menuju kota tujuan.')
            ->assertDontSee('081234567890')
            ->assertDontSee('085711223344')
            ->assertDontSee('Jl. Rahasia Pengirim No. 10')
            ->assertDontSee('Jl. Rahasia Penerima No. 20');
    }

    public function test_public_tracking_search_shows_not_found_state_when_tracking_number_missing(): void
    {
        $response = $this->get(route('tracking.search', [
            'tracking_number' => 'KC00000000000000',
        ]));

        $response->assertStatus(200)
            ->assertSee('Pengiriman Tidak Ditemukan');
    }

    public function test_public_tracking_search_validates_required_tracking_number(): void
    {
        $response = $this->from(route('tracking.index'))
            ->get(route('tracking.search', ['tracking_number' => '']));

        $response->assertRedirect(route('tracking.index'))
            ->assertSessionHasErrors('tracking_number');
    }
}
