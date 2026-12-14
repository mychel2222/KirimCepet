<?php

namespace Tests\Feature\Admin;

use App\Models\Courier;
use App\Models\Shipment;
use App\Models\ShipmentLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShipmentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_shipment_routes(): void
    {
        $shipment = Shipment::factory()->create();

        $this->get(route('admin.shipments.index'))
            ->assertRedirect(route('login'));

        $this->get(route('admin.shipments.show', $shipment))
            ->assertRedirect(route('login'));

        $this->patch(route('admin.shipments.update-status', $shipment), [
            'status' => Shipment::STATUS_DIJEMPUT,
            'location' => 'Surabaya',
        ])->assertRedirect(route('login'));

        $this->patch(route('admin.shipments.assign-courier', $shipment), [
            'courier_id' => 1,
        ])->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_admin_shipment_routes(): void
    {
        $customer = User::factory()->customer()->create();
        $shipment = Shipment::factory()->create(['user_id' => $customer->id]);
        $courier = Courier::factory()->create();

        $this->actingAs($customer)
            ->get(route('admin.shipments.index'))
            ->assertForbidden();

        $this->actingAs($customer)
            ->get(route('admin.shipments.show', $shipment))
            ->assertForbidden();

        $this->actingAs($customer)
            ->patch(route('admin.shipments.update-status', $shipment), [
                'status' => Shipment::STATUS_DIJEMPUT,
                'location' => 'Surabaya',
            ])->assertForbidden();

        $this->actingAs($customer)
            ->patch(route('admin.shipments.assign-courier', $shipment), [
                'courier_id' => $courier->id,
            ])->assertForbidden();
    }

    public function test_admin_can_view_paginated_shipment_list(): void
    {
        $admin = User::factory()->admin()->create();
        $courier = Courier::factory()->create(['name' => 'Arif Rahman']);

        $firstShipment = Shipment::factory()->create([
            'tracking_number' => 'KC20261214000001',
            'sender_name' => 'Budi Pengirim',
            'recipient_name' => 'Sari Penerima',
            'service_type' => 'Next Day',
            'shipping_cost' => 16000,
            'status' => Shipment::STATUS_DIJEMPUT,
            'courier_id' => $courier->id,
            'created_at' => now()->addMinute(),
        ]);

        Shipment::factory()->count(11)->create();

        $response = $this->actingAs($admin)->get(route('admin.shipments.index'));

        $response->assertStatus(200);
        $response->assertSee($firstShipment->tracking_number);
        $response->assertSee('Budi Pengirim');
        $response->assertSee('Sari Penerima');
        $response->assertSee('Next Day');
        $response->assertSee('Rp16.000');
        $response->assertSee('DIJEMPUT');
        $response->assertSee('Arif Rahman');

        $pageTwo = $this->actingAs($admin)->get(route('admin.shipments.index', ['page' => 2]));
        $pageTwo->assertStatus(200);
        $pageTwo->assertSee('Menampilkan 11');
    }

    public function test_admin_can_search_and_filter_shipments(): void
    {
        $admin = User::factory()->admin()->create();

        $matching = Shipment::factory()->create([
            'tracking_number' => 'KC20261214999001',
            'sender_name' => 'Rizky Pratama',
            'recipient_name' => 'Nadia Putri',
            'status' => Shipment::STATUS_TRANSIT,
        ]);

        $other = Shipment::factory()->create([
            'tracking_number' => 'KC20261214999002',
            'sender_name' => 'Andi Wijaya',
            'recipient_name' => 'Dewi Kartika',
            'status' => Shipment::STATUS_DIBUAT,
        ]);

        // Search by tracking number
        $this->actingAs($admin)
            ->get(route('admin.shipments.index', ['search' => '999001']))
            ->assertStatus(200)
            ->assertSee($matching->tracking_number)
            ->assertDontSee($other->tracking_number);

        // Search by recipient name
        $this->actingAs($admin)
            ->get(route('admin.shipments.index', ['search' => 'Nadia']))
            ->assertStatus(200)
            ->assertSee($matching->tracking_number)
            ->assertDontSee($other->tracking_number);

        // Filter by status
        $this->actingAs($admin)
            ->get(route('admin.shipments.index', ['status' => Shipment::STATUS_DIBUAT]))
            ->assertStatus(200)
            ->assertSee($other->tracking_number)
            ->assertDontSee($matching->tracking_number);
    }

    public function test_admin_can_view_shipment_detail_and_status_history(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Operasional']);
        $courier = Courier::factory()->create([
            'name' => 'Dewi Anggraini',
            'phone' => '081270011002',
            'service_area' => 'Malang',
        ]);

        $shipment = Shipment::factory()->create([
            'tracking_number' => 'KC20261214000777',
            'courier_id' => $courier->id,
            'sender_name' => 'Rizky Pratama',
            'sender_address' => 'Jl. Raya Darmo No. 28',
            'recipient_name' => 'Nadia Putri',
            'recipient_address' => 'Jl. Ijen No. 15',
            'service_type' => 'Same Day',
            'shipping_cost' => 24000,
            'status' => Shipment::STATUS_DIJEMPUT,
        ]);

        ShipmentLog::factory()->create([
            'shipment_id' => $shipment->id,
            'status' => Shipment::STATUS_DIJEMPUT,
            'location' => 'Hub Surabaya',
            'description' => 'Paket sudah dijemput oleh kurir.',
            'updated_by' => $admin->id,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.shipments.show', $shipment));

        $response->assertStatus(200);
        $response->assertSee('KC20261214000777');
        $response->assertSee('Jl. Raya Darmo No. 28');
        $response->assertSee('Jl. Ijen No. 15');
        $response->assertSee('Same Day');
        $response->assertSee('Rp24.000');
        $response->assertSee('Dewi Anggraini');
        $response->assertSee('Hub Surabaya');
        $response->assertSee('Paket sudah dijemput oleh kurir.');
        $response->assertSee('Admin Operasional');
    }

    public function test_admin_can_advance_shipment_status_sequentially_and_record_history(): void
    {
        $admin = User::factory()->admin()->create();
        $courier = Courier::factory()->create();
        $shipment = Shipment::factory()->create([
            'status' => Shipment::STATUS_DIBUAT,
            'courier_id' => $courier->id,
        ]);

        $steps = [
            Shipment::STATUS_DIJEMPUT => 'Surabaya',
            Shipment::STATUS_TRANSIT => 'Hub Sidoarjo',
            Shipment::STATUS_DIANTAR => 'Malang',
            Shipment::STATUS_DITERIMA => 'Malang',
        ];

        foreach ($steps as $nextStatus => $location) {
            $response = $this->actingAs($admin)
                ->from(route('admin.shipments.show', $shipment))
                ->patch(route('admin.shipments.update-status', $shipment), [
                    'status' => $nextStatus,
                    'location' => $location,
                    'description' => "Update ke {$nextStatus}",
                ]);

            $response->assertRedirect(route('admin.shipments.show', $shipment));
            $response->assertSessionHas('success');

            $shipment->refresh();
            $this->assertSame($nextStatus, $shipment->status);

            $this->assertDatabaseHas('shipment_logs', [
                'shipment_id' => $shipment->id,
                'status' => $nextStatus,
                'location' => $location,
                'description' => "Update ke {$nextStatus}",
                'updated_by' => $admin->id,
            ]);
        }
    }

    public function test_admin_cannot_skip_or_revert_shipment_status(): void
    {
        $admin = User::factory()->admin()->create();
        $shipment = Shipment::factory()->create([
            'status' => Shipment::STATUS_TRANSIT,
        ]);

        // Attempt to skip DIANTAR -> DITERIMA
        $this->actingAs($admin)
            ->from(route('admin.shipments.show', $shipment))
            ->patch(route('admin.shipments.update-status', $shipment), [
                'status' => Shipment::STATUS_DITERIMA,
                'location' => 'Malang',
            ])
            ->assertRedirect(route('admin.shipments.show', $shipment))
            ->assertSessionHasErrors('status');

        // Attempt to move backward TRANSIT -> DIJEMPUT
        $this->actingAs($admin)
            ->from(route('admin.shipments.show', $shipment))
            ->patch(route('admin.shipments.update-status', $shipment), [
                'status' => Shipment::STATUS_DIJEMPUT,
                'location' => 'Surabaya',
            ])
            ->assertRedirect(route('admin.shipments.show', $shipment))
            ->assertSessionHasErrors('status');

        $shipment->refresh();
        $this->assertSame(Shipment::STATUS_TRANSIT, $shipment->status);
        $this->assertDatabaseCount('shipment_logs', 0);
    }

    public function test_admin_cannot_advance_status_to_diantar_without_assigned_courier(): void
    {
        $admin = User::factory()->admin()->create();
        $shipment = Shipment::factory()->create([
            'status' => Shipment::STATUS_TRANSIT,
            'courier_id' => null,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.shipments.show', $shipment))
            ->patch(route('admin.shipments.update-status', $shipment), [
                'status' => Shipment::STATUS_DIANTAR,
                'location' => 'Malang',
            ])
            ->assertRedirect(route('admin.shipments.show', $shipment))
            ->assertSessionHasErrors('status');

        $shipment->refresh();
        $this->assertSame(Shipment::STATUS_TRANSIT, $shipment->status);
    }

    public function test_status_update_validates_required_fields_and_allowed_values(): void
    {
        $admin = User::factory()->admin()->create();
        $shipment = Shipment::factory()->create(['status' => Shipment::STATUS_DIBUAT]);

        $this->actingAs($admin)
            ->from(route('admin.shipments.show', $shipment))
            ->patch(route('admin.shipments.update-status', $shipment), [
                'status' => 'INVALID_STATUS',
                'location' => '',
            ])
            ->assertRedirect(route('admin.shipments.show', $shipment))
            ->assertSessionHasErrors(['status', 'location']);
    }

    public function test_admin_can_assign_and_replace_courier_on_shipment(): void
    {
        $admin = User::factory()->admin()->create();
        $courierOne = Courier::factory()->create([
            'name' => 'Arif Rahman',
            'phone' => '081270011001',
            'service_area' => 'Surabaya',
            'status' => Courier::STATUS_TERSEDIA,
        ]);
        $courierTwo = Courier::factory()->onRoute()->create([
            'name' => 'Satria Wibowo',
            'phone' => '081270011003',
            'service_area' => 'Jember',
        ]);

        $shipment = Shipment::factory()->create([
            'status' => Shipment::STATUS_TRANSIT,
            'courier_id' => null,
        ]);

        // Initial assignment
        $this->actingAs($admin)
            ->from(route('admin.shipments.show', $shipment))
            ->patch(route('admin.shipments.assign-courier', $shipment), [
                'courier_id' => $courierOne->id,
            ])
            ->assertRedirect(route('admin.shipments.show', $shipment))
            ->assertSessionHas('success');

        $shipment->refresh();
        $this->assertSame($courierOne->id, $shipment->courier_id);
        $this->assertDatabaseHas('shipment_logs', [
            'shipment_id' => $shipment->id,
            'status' => Shipment::STATUS_TRANSIT,
            'updated_by' => $admin->id,
        ]);

        // Replace courier
        $this->actingAs($admin)
            ->from(route('admin.shipments.show', $shipment))
            ->patch(route('admin.shipments.assign-courier', $shipment), [
                'courier_id' => $courierTwo->id,
            ])
            ->assertRedirect(route('admin.shipments.show', $shipment))
            ->assertSessionHas('success');

        $shipment->refresh();
        $this->assertSame($courierTwo->id, $shipment->courier_id);
        $this->assertDatabaseCount('shipment_logs', 2);
    }

    public function test_admin_cannot_assign_inactive_or_nonexistent_courier_or_modify_delivered_shipment(): void
    {
        $admin = User::factory()->admin()->create();
        $inactiveCourier = Courier::factory()->inactive()->create(['name' => 'Putri Anjani']);
        $activeCourier = Courier::factory()->create();

        $shipment = Shipment::factory()->create([
            'status' => Shipment::STATUS_TRANSIT,
            'courier_id' => null,
        ]);

        // Inactive courier rejected
        $this->actingAs($admin)
            ->from(route('admin.shipments.show', $shipment))
            ->patch(route('admin.shipments.assign-courier', $shipment), [
                'courier_id' => $inactiveCourier->id,
            ])
            ->assertRedirect(route('admin.shipments.show', $shipment))
            ->assertSessionHasErrors('courier_id');

        $this->assertNull($shipment->fresh()->courier_id);

        // Non-existent courier rejected
        $this->actingAs($admin)
            ->from(route('admin.shipments.show', $shipment))
            ->patch(route('admin.shipments.assign-courier', $shipment), [
                'courier_id' => 999999,
            ])
            ->assertRedirect(route('admin.shipments.show', $shipment))
            ->assertSessionHasErrors('courier_id');

        // Delivered shipment courier assignment locked
        $deliveredShipment = Shipment::factory()->create([
            'status' => Shipment::STATUS_DITERIMA,
            'courier_id' => $activeCourier->id,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.shipments.show', $deliveredShipment))
            ->patch(route('admin.shipments.assign-courier', $deliveredShipment), [
                'courier_id' => $activeCourier->id,
            ])
            ->assertRedirect(route('admin.shipments.show', $deliveredShipment))
            ->assertSessionHasErrors('courier_id');
    }
}
