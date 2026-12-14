<?php

namespace App\Services;

use App\Models\Shipment;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdminReportService
{
    /**
     * Build aggregated operational report data for a date range.
     *
     * @return array{
     *     totalShipments: int,
     *     totalRevenue: float,
     *     statusCounts: array<string, int>,
     *     dailyRecap: array<int, array{raw_date: string, label: string, total: int, delivered: int, revenue: float}>,
     *     courierBreakdown: Collection<int, object>
     * }
     */
    public function buildReport(Carbon $startDate, Carbon $endDate): array
    {
        $summary = Shipment::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('COUNT(*) as total_shipments, COALESCE(SUM(shipping_cost), 0) as total_revenue')
            ->first();

        $totalShipments = (int) ($summary->total_shipments ?? 0);
        $totalRevenue = (float) ($summary->total_revenue ?? 0);

        $statusRaw = Shipment::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [];
        foreach (Shipment::STATUSES as $status) {
            $statusCounts[$status] = (int) ($statusRaw[$status] ?? 0);
        }

        $dailyRows = Shipment::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw(
                'DATE(created_at) as report_date, COUNT(*) as total, SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as delivered, COALESCE(SUM(shipping_cost), 0) as revenue',
                [Shipment::STATUS_DITERIMA]
            )
            ->groupByRaw('DATE(created_at)')
            ->orderBy('report_date')
            ->get()
            ->keyBy('report_date');

        $dailyRecap = [];
        $cursor = $startDate->copy()->startOfDay();
        $lastDay = $endDate->copy()->startOfDay();

        // Cap daily calendar expansion at 366 days to protect memory on huge custom ranges.
        if ($cursor->diffInDays($lastDay) <= 366) {
            while ($cursor->lte($lastDay)) {
                $dateKey = $cursor->toDateString();
                $row = $dailyRows->get($dateKey);

                $dailyRecap[] = [
                    'raw_date' => $dateKey,
                    'label' => $cursor->format('d M Y'),
                    'total' => (int) ($row->total ?? 0),
                    'delivered' => (int) ($row->delivered ?? 0),
                    'revenue' => (float) ($row->revenue ?? 0),
                ];

                $cursor->addDay();
            }
            $dailyRecap = array_reverse($dailyRecap);
        } else {
            foreach ($dailyRows->sortKeysDesc() as $dateKey => $row) {
                $dailyRecap[] = [
                    'raw_date' => $dateKey,
                    'label' => Carbon::parse($dateKey)->format('d M Y'),
                    'total' => (int) $row->total,
                    'delivered' => (int) $row->delivered,
                    'revenue' => (float) $row->revenue,
                ];
            }
        }

        $courierBreakdown = Shipment::query()
            ->leftJoin('couriers', 'shipments.courier_id', '=', 'couriers.id')
            ->whereBetween('shipments.created_at', [$startDate, $endDate])
            ->selectRaw(
                'shipments.courier_id, couriers.name as courier_name, couriers.service_area as courier_area, couriers.status as courier_status, COUNT(shipments.id) as total_shipments, SUM(CASE WHEN shipments.status = ? THEN 1 ELSE 0 END) as delivered_shipments, COALESCE(SUM(shipments.shipping_cost), 0) as total_revenue',
                [Shipment::STATUS_DITERIMA]
            )
            ->groupBy('shipments.courier_id', 'couriers.name', 'couriers.service_area', 'couriers.status')
            ->orderByDesc('total_shipments')
            ->get();

        return [
            'totalShipments' => $totalShipments,
            'totalRevenue' => $totalRevenue,
            'statusCounts' => $statusCounts,
            'dailyRecap' => $dailyRecap,
            'courierBreakdown' => $courierBreakdown,
        ];
    }

    /**
     * Build the base query for streaming filtered CSV exports.
     */
    public function exportQuery(Carbon $startDate, Carbon $endDate): Builder
    {
        return Shipment::query()
            ->with('courier')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at')
            ->orderBy('id');
    }
}
