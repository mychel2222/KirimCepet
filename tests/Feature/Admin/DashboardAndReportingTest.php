<?php

namespace Tests\Feature\Admin;

use App\Models\Courier;
use App\Models\Shipment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardAndReportingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_dashboard_reports_and_export(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.reports.index'))->assertRedirect(route('login'));
        $this->get(route('admin.reports.export'))->assertRedirect(route('login'));
    }

    public function test_customer_cannot_access_admin_dashboard_reports_or_export(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.reports.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.reports.export'))->assertForbidden();
    }

    public function test_admin_can_open_dashboard_with_accurate_statistics_and_recent_shipments(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-14 14:00:00'));

        try {
            $admin = User::factory()->admin()->create();

            // 2 available, 1 on route, 1 inactive => 3 active couriers
            $availableCourier = Courier::factory()->create(['status' => Courier::STATUS_TERSEDIA]);
            Courier::factory()->create(['status' => Courier::STATUS_TERSEDIA]);
            Courier::factory()->onRoute()->create();
            Courier::factory()->inactive()->create();

            // Today shipments (3)
            Shipment::factory()->create([
                'tracking_number' => 'KC20261214000001',
                'sender_name' => 'Rizky Pengirim',
                'recipient_name' => 'Nadia Penerima',
                'recipient_city' => 'Malang',
                'status' => Shipment::STATUS_DIBUAT,
                'created_at' => Carbon::today()->setHour(9),
            ]);
            Shipment::factory()->create([
                'tracking_number' => 'KC20261214000002',
                'status' => Shipment::STATUS_DIJEMPUT,
                'created_at' => Carbon::today()->setHour(10),
            ]);
            Shipment::factory()->create([
                'tracking_number' => 'KC20261214000003',
                'courier_id' => $availableCourier->id,
                'status' => Shipment::STATUS_DIANTAR,
                'created_at' => Carbon::today()->setHour(11),
            ]);

            // Older shipments (3)
            Shipment::factory()->create([
                'tracking_number' => 'KC20261210000004',
                'status' => Shipment::STATUS_TRANSIT,
                'created_at' => Carbon::today()->subDays(4),
            ]);
            Shipment::factory()->create([
                'tracking_number' => 'KC20261209000005',
                'status' => Shipment::STATUS_DITERIMA,
                'created_at' => Carbon::today()->subDays(5),
            ]);
            Shipment::factory()->create([
                'tracking_number' => 'KC20261208000006',
                'status' => Shipment::STATUS_DITERIMA,
                'created_at' => Carbon::today()->subDays(6),
            ]);

            $response = $this->actingAs($admin)->get(route('admin.dashboard'));

            $response->assertStatus(200);
            $response->assertViewHas('totalShipments', 6);
            $response->assertViewHas('todayShipments', 3);
            $response->assertViewHas('activeCouriers', 3);
            $response->assertViewHas('availableCouriers', 2);
            $response->assertViewHas('onRouteCouriers', 1);
            $response->assertViewHas('statusCounts', [
                Shipment::STATUS_DIBUAT => 1,
                Shipment::STATUS_DIJEMPUT => 1,
                Shipment::STATUS_TRANSIT => 1,
                Shipment::STATUS_DIANTAR => 1,
                Shipment::STATUS_DITERIMA => 2,
            ]);

            $response->assertSee('KC20261214000001');
            $response->assertSee('Rizky Pengirim');
            $response->assertSee('Nadia Penerima');
            $response->assertSee('Malang');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_dashboard_and_reports_handle_empty_database_gracefully(): void
    {
        $admin = User::factory()->admin()->create();

        $dashboard = $this->actingAs($admin)->get(route('admin.dashboard'));
        $dashboard->assertStatus(200);
        $dashboard->assertViewHas('totalShipments', 0);
        $dashboard->assertViewHas('todayShipments', 0);
        $dashboard->assertViewHas('activeCouriers', 0);
        $dashboard->assertSee('Belum ada data pengiriman terbaru.');

        $report = $this->actingAs($admin)->get(route('admin.reports.index'));
        $report->assertStatus(200);
        $report->assertViewHas('totalShipments', 0);
        $report->assertViewHas('totalRevenue', 0.0);
        $report->assertSee('Belum ada data pengiriman untuk kurir pada periode ini.');
    }

    public function test_report_period_filters_aggregate_shipments_and_couriers_accurately(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-14 15:00:00'));

        try {
            $admin = User::factory()->admin()->create();
            $courier = Courier::factory()->create(['name' => 'Arif Rahman', 'service_area' => 'Surabaya']);

            // Today: 1 shipment (Rp16.000)
            Shipment::factory()->create([
                'courier_id' => $courier->id,
                'status' => Shipment::STATUS_DITERIMA,
                'shipping_cost' => 16000,
                'created_at' => Carbon::today()->setHour(10),
            ]);

            // 5 days ago (within 7days, 30days, this_month): 1 shipment (Rp24.000)
            Shipment::factory()->create([
                'courier_id' => $courier->id,
                'status' => Shipment::STATUS_TRANSIT,
                'shipping_cost' => 24000,
                'created_at' => Carbon::today()->subDays(5),
            ]);

            // 20 days ago (outside 7days and this_month since Dec 14, inside 30days): 1 shipment (Rp12.000)
            Shipment::factory()->create([
                'courier_id' => null,
                'status' => Shipment::STATUS_DIBUAT,
                'shipping_cost' => 12000,
                'created_at' => Carbon::today()->subDays(20),
            ]);

            // Today filter
            $this->actingAs($admin)
                ->get(route('admin.reports.index', ['period' => 'today']))
                ->assertStatus(200)
                ->assertViewHas('totalShipments', 1)
                ->assertViewHas('totalRevenue', 16000.0)
                ->assertSee('Arif Rahman');

            // 7 days filter
            $this->actingAs($admin)
                ->get(route('admin.reports.index', ['period' => '7days']))
                ->assertStatus(200)
                ->assertViewHas('totalShipments', 2)
                ->assertViewHas('totalRevenue', 40000.0);

            // This month filter (Dec 1 - Dec 14 => excludes Nov 24 which is 20 days ago)
            $this->actingAs($admin)
                ->get(route('admin.reports.index', ['period' => 'this_month']))
                ->assertStatus(200)
                ->assertViewHas('totalShipments', 2)
                ->assertViewHas('totalRevenue', 40000.0);

            // 30 days filter (includes all 3)
            $this->actingAs($admin)
                ->get(route('admin.reports.index', ['period' => '30days']))
                ->assertStatus(200)
                ->assertViewHas('totalShipments', 3)
                ->assertViewHas('totalRevenue', 52000.0);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_custom_date_range_filter_works_and_validates_invalid_dates(): void
    {
        $admin = User::factory()->admin()->create();

        Shipment::factory()->create([
            'tracking_number' => 'KC20261105000001',
            'shipping_cost' => 18000,
            'created_at' => Carbon::parse('2026-11-05 12:00:00'),
        ]);

        Shipment::factory()->create([
            'tracking_number' => 'KC20261125000002',
            'shipping_cost' => 30000,
            'created_at' => Carbon::parse('2026-11-25 12:00:00'),
        ]);

        // Custom range includes only Nov 1..Nov 10
        $this->actingAs($admin)
            ->get(route('admin.reports.index', [
                'period' => 'custom',
                'start_date' => '2026-11-01',
                'end_date' => '2026-11-10',
            ]))
            ->assertStatus(200)
            ->assertViewHas('totalShipments', 1)
            ->assertViewHas('totalRevenue', 18000.0);

        // Invalid range: end_date before start_date
        $this->actingAs($admin)
            ->from(route('admin.reports.index'))
            ->get(route('admin.reports.index', [
                'period' => 'custom',
                'start_date' => '2026-11-15',
                'end_date' => '2026-11-01',
            ]))
            ->assertRedirect(route('admin.reports.index'))
            ->assertSessionHasErrors('end_date');
    }

    public function test_admin_can_export_filtered_report_as_csv(): void
    {
        $admin = User::factory()->admin()->create();
        $courier = Courier::factory()->create(['name' => 'Dewi Anggraini']);

        Shipment::factory()->create([
            'tracking_number' => 'KC20261105000111',
            'sender_name' => 'Rizky Pratama',
            'recipient_name' => 'Nadia Putri',
            'courier_id' => $courier->id,
            'status' => Shipment::STATUS_DITERIMA,
            'shipping_cost' => 16000,
            'created_at' => Carbon::parse('2026-11-05 14:00:00'),
        ]);

        Shipment::factory()->create([
            'tracking_number' => 'KC20261125000222',
            'sender_name' => 'Budi Santoso',
            'recipient_name' => 'Lia Kartika',
            'created_at' => Carbon::parse('2026-11-25 14:00:00'),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.reports.export', [
            'period' => 'custom',
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-10',
        ]));

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString(
            'laporan-pengiriman-kirimcepat-20261101-sd-20261110.csv',
            (string) $response->headers->get('Content-Disposition')
        );

        $csv = $response->streamedContent();

        $this->assertStringContainsString('Nomor Resi', $csv);
        $this->assertStringContainsString('KC20261105000111', $csv);
        $this->assertStringContainsString('Dewi Anggraini', $csv);
        $this->assertStringNotContainsString('KC20261125000222', $csv);
    }
}
