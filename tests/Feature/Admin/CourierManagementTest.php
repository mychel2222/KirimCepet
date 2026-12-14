<?php

namespace Tests\Feature\Admin;

use App\Models\Courier;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourierManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_customer_cannot_access_courier_management_routes(): void
    {
        $courier = Courier::factory()->create();
        $customer = User::factory()->customer()->create();

        // Guest redirects to login
        $this->get(route('admin.couriers.index'))->assertRedirect(route('login'));
        $this->get(route('admin.couriers.create'))->assertRedirect(route('login'));
        $this->post(route('admin.couriers.store'), [])->assertRedirect(route('login'));
        $this->get(route('admin.couriers.edit', $courier))->assertRedirect(route('login'));
        $this->put(route('admin.couriers.update', $courier), [])->assertRedirect(route('login'));
        $this->patch(route('admin.couriers.update-status', $courier), [])->assertRedirect(route('login'));
        $this->delete(route('admin.couriers.destroy', $courier))->assertRedirect(route('login'));

        // Customer gets 403 Forbidden
        $this->actingAs($customer)->get(route('admin.couriers.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.couriers.create'))->assertForbidden();
        $this->actingAs($customer)->post(route('admin.couriers.store'), [
            'name' => 'Budi',
            'phone' => '081200001111',
            'service_area' => 'Surabaya',
            'status' => Courier::STATUS_TERSEDIA,
        ])->assertForbidden();
        $this->actingAs($customer)->get(route('admin.couriers.edit', $courier))->assertForbidden();
        $this->actingAs($customer)->put(route('admin.couriers.update', $courier), [
            'name' => 'Edited',
            'phone' => $courier->phone,
            'service_area' => 'Malang',
            'status' => Courier::STATUS_TERSEDIA,
        ])->assertForbidden();
        $this->actingAs($customer)->patch(route('admin.couriers.update-status', $courier), [
            'status' => Courier::STATUS_TIDAK_AKTIF,
        ])->assertForbidden();
        $this->actingAs($customer)->delete(route('admin.couriers.destroy', $courier))->assertForbidden();
    }

    public function test_admin_can_view_paginated_courier_list(): void
    {
        $admin = User::factory()->admin()->create();

        $featured = Courier::factory()->create([
            'name' => 'Satria Wibowo',
            'phone' => '081270011003',
            'service_area' => 'Jember',
            'status' => Courier::STATUS_TERSEDIA,
            'created_at' => now()->addMinute(),
        ]);

        Courier::factory()->count(11)->create();

        $response = $this->actingAs($admin)->get(route('admin.couriers.index'));

        $response->assertStatus(200);
        $response->assertSee('Satria Wibowo');
        $response->assertSee('081270011003');
        $response->assertSee('Jember');
        $response->assertSee($featured->status);

        $pageTwo = $this->actingAs($admin)->get(route('admin.couriers.index', ['page' => 2]));
        $pageTwo->assertStatus(200);
        $pageTwo->assertSee('Menampilkan 11');
    }

    public function test_admin_can_search_and_filter_couriers(): void
    {
        $admin = User::factory()->admin()->create();

        $match = Courier::factory()->onRoute()->create([
            'name' => 'Dewi Anggraini',
            'phone' => '081270011002',
            'service_area' => 'Malang',
        ]);

        $other = Courier::factory()->inactive()->create([
            'name' => 'Putri Anjani',
            'phone' => '081270011005',
            'service_area' => 'Kediri',
        ]);

        // Search by name
        $this->actingAs($admin)
            ->get(route('admin.couriers.index', ['search' => 'Dewi']))
            ->assertStatus(200)
            ->assertSee($match->name)
            ->assertDontSee($other->name);

        // Search by service area
        $this->actingAs($admin)
            ->get(route('admin.couriers.index', ['search' => 'Kediri']))
            ->assertStatus(200)
            ->assertSee($other->name)
            ->assertDontSee($match->name);

        // Filter by status
        $this->actingAs($admin)
            ->get(route('admin.couriers.index', ['status' => Courier::STATUS_DI_JALAN]))
            ->assertStatus(200)
            ->assertSee($match->name)
            ->assertDontSee($other->name);
    }

    public function test_admin_can_create_courier(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.couriers.create'))
            ->assertStatus(200)
            ->assertSee('Tambah kurir baru');

        $response = $this->actingAs($admin)->post(route('admin.couriers.store'), [
            'name' => 'Bagas Pratama',
            'phone' => '081355556666',
            'service_area' => 'Gresik',
            'status' => Courier::STATUS_TERSEDIA,
        ]);

        $response->assertRedirect(route('admin.couriers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('couriers', [
            'name' => 'Bagas Pratama',
            'phone' => '081355556666',
            'service_area' => 'Gresik',
            'status' => Courier::STATUS_TERSEDIA,
        ]);
    }

    public function test_admin_can_edit_and_update_courier(): void
    {
        $admin = User::factory()->admin()->create();
        $courier = Courier::factory()->create([
            'name' => 'Rama Aditya',
            'phone' => '081270011004',
            'service_area' => 'Sidoarjo',
            'status' => Courier::STATUS_TERSEDIA,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.couriers.edit', $courier))
            ->assertStatus(200)
            ->assertSee('Rama Aditya')
            ->assertSee('081270011004')
            ->assertSee('Sidoarjo');

        $response = $this->actingAs($admin)->put(route('admin.couriers.update', $courier), [
            'name' => 'Rama Aditya Putra',
            'phone' => '081270011004',
            'service_area' => 'Surabaya',
            'status' => Courier::STATUS_DI_JALAN,
        ]);

        $response->assertRedirect(route('admin.couriers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'name' => 'Rama Aditya Putra',
            'phone' => '081270011004',
            'service_area' => 'Surabaya',
            'status' => Courier::STATUS_DI_JALAN,
        ]);
    }

    public function test_admin_can_update_courier_status_when_safe(): void
    {
        $admin = User::factory()->admin()->create();
        $courier = Courier::factory()->create(['status' => Courier::STATUS_TERSEDIA]);

        $this->actingAs($admin)
            ->from(route('admin.couriers.index'))
            ->patch(route('admin.couriers.update-status', $courier), [
                'status' => Courier::STATUS_DI_JALAN,
            ])
            ->assertRedirect(route('admin.couriers.index'))
            ->assertSessionHas('success');

        $this->assertSame(Courier::STATUS_DI_JALAN, $courier->fresh()->status);

        $this->actingAs($admin)
            ->from(route('admin.couriers.index'))
            ->patch(route('admin.couriers.update-status', $courier), [
                'status' => Courier::STATUS_TIDAK_AKTIF,
            ])
            ->assertRedirect(route('admin.couriers.index'))
            ->assertSessionHas('success');

        $this->assertSame(Courier::STATUS_TIDAK_AKTIF, $courier->fresh()->status);
    }

    public function test_admin_cannot_deactivate_courier_with_active_shipments(): void
    {
        $admin = User::factory()->admin()->create();
        $courier = Courier::factory()->onRoute()->create();

        Shipment::factory()->create([
            'courier_id' => $courier->id,
            'status' => Shipment::STATUS_DIANTAR,
        ]);

        // Blocked via status endpoint
        $this->actingAs($admin)
            ->from(route('admin.couriers.index'))
            ->patch(route('admin.couriers.update-status', $courier), [
                'status' => Courier::STATUS_TIDAK_AKTIF,
            ])
            ->assertRedirect(route('admin.couriers.index'))
            ->assertSessionHas('error');

        $this->assertSame(Courier::STATUS_DI_JALAN, $courier->fresh()->status);

        // Blocked via full update endpoint
        $this->actingAs($admin)
            ->from(route('admin.couriers.edit', $courier))
            ->put(route('admin.couriers.update', $courier), [
                'name' => $courier->name,
                'phone' => $courier->phone,
                'service_area' => $courier->service_area,
                'status' => Courier::STATUS_TIDAK_AKTIF,
            ])
            ->assertRedirect(route('admin.couriers.edit', $courier))
            ->assertSessionHas('error');

        $this->assertSame(Courier::STATUS_DI_JALAN, $courier->fresh()->status);
    }

    public function test_courier_validation_rules_reject_invalid_and_duplicate_inputs(): void
    {
        $admin = User::factory()->admin()->create();
        $existing = Courier::factory()->create(['phone' => '081233334444']);
        $other = Courier::factory()->create(['phone' => '081299998888']);

        // Store validation
        $this->actingAs($admin)
            ->from(route('admin.couriers.create'))
            ->post(route('admin.couriers.store'), [
                'name' => '',
                'phone' => '081233334444',
                'service_area' => '',
                'status' => 'INVALID',
            ])
            ->assertRedirect(route('admin.couriers.create'))
            ->assertSessionHasErrors(['name', 'phone', 'service_area', 'status']);

        // Update validation (duplicate phone belonging to another courier)
        $this->actingAs($admin)
            ->from(route('admin.couriers.edit', $other))
            ->put(route('admin.couriers.update', $other), [
                'name' => 'Updated',
                'phone' => $existing->phone,
                'service_area' => 'Malang',
                'status' => 'INVALID',
            ])
            ->assertRedirect(route('admin.couriers.edit', $other))
            ->assertSessionHasErrors(['phone', 'status']);

        // Status endpoint validation
        $this->actingAs($admin)
            ->from(route('admin.couriers.index'))
            ->patch(route('admin.couriers.update-status', $other), [
                'status' => 'UNKNOWN',
            ])
            ->assertRedirect(route('admin.couriers.index'))
            ->assertSessionHasErrors('status');
    }

    public function test_courier_with_shipment_relation_cannot_be_deleted_while_unused_courier_can_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();

        $courierWithActive = Courier::factory()->create(['name' => 'Kurir Aktif']);
        Shipment::factory()->create([
            'courier_id' => $courierWithActive->id,
            'status' => Shipment::STATUS_DIANTAR,
        ]);

        $courierWithHistory = Courier::factory()->create(['name' => 'Kurir Histori']);
        Shipment::factory()->create([
            'courier_id' => $courierWithHistory->id,
            'status' => Shipment::STATUS_DITERIMA,
        ]);

        $unusedCourier = Courier::factory()->create(['name' => 'Kurir Baru']);

        // Cannot delete courier with active shipment
        $this->actingAs($admin)
            ->from(route('admin.couriers.index'))
            ->delete(route('admin.couriers.destroy', $courierWithActive))
            ->assertRedirect(route('admin.couriers.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('couriers', ['id' => $courierWithActive->id]);

        // Cannot delete courier with historical shipment
        $this->actingAs($admin)
            ->from(route('admin.couriers.index'))
            ->delete(route('admin.couriers.destroy', $courierWithHistory))
            ->assertRedirect(route('admin.couriers.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('couriers', ['id' => $courierWithHistory->id]);

        // Can safely delete courier without any shipment relation
        $this->actingAs($admin)
            ->from(route('admin.couriers.index'))
            ->delete(route('admin.couriers.destroy', $unusedCourier))
            ->assertRedirect(route('admin.couriers.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('couriers', ['id' => $unusedCourier->id]);
    }

    public function test_shipment_courier_assignment_continues_to_work_with_managed_couriers(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.couriers.store'), [
            'name' => 'Kurir Siap Tugas',
            'phone' => '081288887777',
            'service_area' => 'Pasuruan',
            'status' => Courier::STATUS_TERSEDIA,
        ])->assertRedirect(route('admin.couriers.index'));

        $courier = Courier::where('phone', '081288887777')->firstOrFail();
        $shipment = Shipment::factory()->create([
            'status' => Shipment::STATUS_TRANSIT,
            'courier_id' => null,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.shipments.show', $shipment))
            ->patch(route('admin.shipments.assign-courier', $shipment), [
                'courier_id' => $courier->id,
            ])
            ->assertRedirect(route('admin.shipments.show', $shipment))
            ->assertSessionHas('success');

        $this->assertSame($courier->id, $shipment->fresh()->courier_id);
    }
}
