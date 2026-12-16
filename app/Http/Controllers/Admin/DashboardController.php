<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use App\Models\Shipment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Compact 3-letter codes for major East Java cities shown in route columns.
     *
     * @var array<string, string>
     */
    public const CITY_CODES = [
        'Surabaya' => 'SBY',
        'Sidoarjo' => 'SDA',
        'Gresik' => 'GRS',
        'Malang' => 'MLG',
        'Batu' => 'BTU',
        'Mojokerto' => 'MJK',
        'Pasuruan' => 'PSR',
        'Probolinggo' => 'PBL',
        'Kediri' => 'KDR',
        'Blitar' => 'BLT',
        'Tulungagung' => 'TLG',
        'Madiun' => 'MDN',
        'Jember' => 'JBR',
        'Banyuwangi' => 'BWI',
        'Lumajang' => 'LMJ',
        'Bondowoso' => 'BWS',
        'Situbondo' => 'STB',
        'Jombang' => 'JBG',
        'Nganjuk' => 'NJK',
        'Tuban' => 'TBN',
        'Lamongan' => 'LMG',
        'Bojonegoro' => 'BJN',
        'Ponorogo' => 'PNG',
        'Ngawi' => 'NGW',
        'Magetan' => 'MGT',
        'Pacitan' => 'PCT',
        'Trenggalek' => 'TRG',
        'Bangkalan' => 'BKL',
        'Sampang' => 'SPG',
        'Pamekasan' => 'PMK',
        'Sumenep' => 'SMP',
    ];

    /**
     * Display the Admin operational dashboard with real-time statistics, charts, monitoring table, and quick actions.
     */
    public function __invoke(Request $request): View
    {
        $selectedDateInput = trim((string) $request->query('date', ''));
        try {
            $selectedDate = $selectedDateInput !== ''
                ? Carbon::parse($selectedDateInput)->startOfDay()
                : Carbon::today();
        } catch (\Throwable) {
            $selectedDate = Carbon::today();
        }

        $selectedDayStart = $selectedDate->copy()->startOfDay();
        $selectedDayEnd = $selectedDate->copy()->endOfDay();
        $yesterdayStart = $selectedDate->copy()->subDay()->startOfDay();
        $yesterdayEnd = $selectedDate->copy()->subDay()->endOfDay();

        // Overall status distribution (preserved for existing dashboard contract)
        $statusCountsRaw = Shipment::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [];
        foreach (Shipment::STATUSES as $status) {
            $statusCounts[$status] = (int) ($statusCountsRaw[$status] ?? 0);
        }

        $totalShipments = array_sum($statusCounts);

        // Selected day operational KPIs
        $todayStatusRaw = Shipment::query()
            ->whereBetween('created_at', [$selectedDayStart, $selectedDayEnd])
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $todayStatusCounts = [];
        foreach (Shipment::STATUSES as $status) {
            $todayStatusCounts[$status] = (int) ($todayStatusRaw[$status] ?? 0);
        }

        $todayShipments = array_sum($todayStatusCounts);
        $todayDeliveredShipments = $todayStatusCounts[Shipment::STATUS_DITERIMA];
        $todayActiveShipments = $todayShipments - $todayDeliveredShipments;
        $todayDeliveredRate = $todayShipments > 0
            ? round(($todayDeliveredShipments / $todayShipments) * 100, 1)
            : 0.0;

        $todayRevenue = (float) Shipment::query()
            ->whereBetween('created_at', [$selectedDayStart, $selectedDayEnd])
            ->sum('shipping_cost');

        $yesterdayShipments = Shipment::query()
            ->whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])
            ->count();

        $todayDelta = $todayShipments - $yesterdayShipments;

        // Courier statistics (preserved for existing dashboard contract)
        $courierCountsRaw = Courier::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $availableCouriers = (int) ($courierCountsRaw[Courier::STATUS_TERSEDIA] ?? 0);
        $onRouteCouriers = (int) ($courierCountsRaw[Courier::STATUS_DI_JALAN] ?? 0);
        $activeCouriers = $availableCouriers + $onRouteCouriers;

        // Volume chart series (7 or 14 days ending on selected date)
        $rangeDays = (int) $request->query('range', 7);
        if (! in_array($rangeDays, [7, 14], true)) {
            $rangeDays = 7;
        }

        $chartStart = $selectedDate->copy()->subDays($rangeDays - 1)->startOfDay();
        $chartShipments = Shipment::query()
            ->whereBetween('created_at', [$chartStart, $selectedDayEnd])
            ->get(['created_at']);

        $dailyCounts = [];
        foreach ($chartShipments as $row) {
            $key = $row->created_at->format('Y-m-d');
            $dailyCounts[$key] = ($dailyCounts[$key] ?? 0) + 1;
        }

        $volumeSeries = [];
        $maxVolume = 0;
        $periodTotalShipments = 0;

        for ($offset = $rangeDays - 1; $offset >= 0; $offset--) {
            $day = $selectedDate->copy()->subDays($offset);
            $key = $day->format('Y-m-d');
            $count = (int) ($dailyCounts[$key] ?? 0);
            $periodTotalShipments += $count;
            if ($count > $maxVolume) {
                $maxVolume = $count;
            }
            $volumeSeries[] = [
                'date' => $key,
                'label' => $day->locale('id')->translatedFormat('j M'),
                'count' => $count,
                'is_latest' => $offset === 0,
            ];
        }

        // Nice rounded Y-axis ceiling (minimum 3 so ticks are clean integers)
        if ($maxVolume <= 3) {
            $chartMax = 3;
        } elseif ($maxVolume <= 15) {
            $chartMax = (int) (ceil($maxVolume / 3) * 3);
        } elseif ($maxVolume <= 60) {
            $chartMax = (int) (ceil($maxVolume / 15) * 15);
        } else {
            $chartMax = (int) (ceil($maxVolume / 30) * 30);
        }

        $chartTicks = [
            $chartMax,
            (int) round($chartMax * 2 / 3),
            (int) round($chartMax / 3),
            0,
        ];

        $periodDateRangeLabel = $chartStart->locale('id')->translatedFormat('j')
            .'–'
            .$selectedDate->locale('id')->translatedFormat('j F Y');

        // Monitoring table filters & pagination
        $search = trim((string) $request->query('search', ''));
        $filterStatus = strtoupper(trim((string) $request->query('status', '')));
        $filterPeriod = trim((string) $request->query('period', 'all'));

        $monitoringQuery = Shipment::query()
            ->with(['courier', 'user'])
            ->latest('created_at')
            ->latest('id');

        if ($search !== '') {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $like = "%{$escaped}%";
            $monitoringQuery->where(function ($q) use ($like): void {
                $q->where('tracking_number', 'LIKE', $like)
                    ->orWhere('sender_name', 'LIKE', $like)
                    ->orWhere('recipient_name', 'LIKE', $like)
                    ->orWhere('recipient_city', 'LIKE', $like);
            });
        }

        if ($filterStatus !== '' && in_array($filterStatus, Shipment::STATUSES, true)) {
            $monitoringQuery->where('status', $filterStatus);
        } else {
            $filterStatus = '';
        }

        if ($filterPeriod === 'today') {
            $monitoringQuery->whereBetween('created_at', [$selectedDayStart, $selectedDayEnd]);
        } elseif ($filterPeriod === '7days') {
            $monitoringQuery->whereBetween('created_at', [$selectedDate->copy()->subDays(6)->startOfDay(), $selectedDayEnd]);
        } elseif ($filterPeriod === '30days') {
            $monitoringQuery->whereBetween('created_at', [$selectedDate->copy()->subDays(29)->startOfDay(), $selectedDayEnd]);
        } else {
            $filterPeriod = 'all';
        }

        $recentShipments = $monitoringQuery->paginate(6)->withQueryString();

        // Selected shipment for bottom operational panels (Status Management + Courier Assignment)
        $selectedId = (int) $request->query('selected', 0);
        $selectedShipment = null;

        if ($selectedId > 0) {
            $selectedShipment = Shipment::with(['courier', 'user', 'logs'])->find($selectedId);
        }

        if (! $selectedShipment && $recentShipments->isNotEmpty()) {
            $selectedShipment = $recentShipments->first()->loadMissing(['courier', 'user', 'logs']);
        }

        // Assignable couriers + their assignment count for selected day
        $assignableCouriers = Courier::query()
            ->whereIn('status', [Courier::STATUS_TERSEDIA, Courier::STATUS_DI_JALAN])
            ->withCount([
                'shipments as today_shipments_count' => function ($query) use ($selectedDayStart, $selectedDayEnd): void {
                    $query->whereBetween('created_at', [$selectedDayStart, $selectedDayEnd]);
                },
            ])
            ->orderBy('name')
            ->get();

        // Recent 7 date choices for header date dropdown
        $dateOptions = [];
        for ($i = 0; $i < 7; $i++) {
            $d = Carbon::today()->subDays($i);
            $dateOptions[] = [
                'value' => $d->format('Y-m-d'),
                'label' => $d->locale('id')->translatedFormat('j F Y'),
            ];
        }

        return view('admin.dashboard', [
            // Existing contract variables
            'totalShipments' => $totalShipments,
            'statusCounts' => $statusCounts,
            'todayShipments' => $todayShipments,
            'activeCouriers' => $activeCouriers,
            'availableCouriers' => $availableCouriers,
            'onRouteCouriers' => $onRouteCouriers,
            'recentShipments' => $recentShipments,

            // Operational dashboard analytics & controls
            'selectedDate' => $selectedDate,
            'dateOptions' => $dateOptions,
            'todayDelta' => $todayDelta,
            'todayActiveShipments' => $todayActiveShipments,
            'todayDeliveredShipments' => $todayDeliveredShipments,
            'todayDeliveredRate' => $todayDeliveredRate,
            'todayRevenue' => $todayRevenue,
            'todayStatusCounts' => $todayStatusCounts,
            'rangeDays' => $rangeDays,
            'periodTotalShipments' => $periodTotalShipments,
            'periodDateRangeLabel' => $periodDateRangeLabel,
            'volumeSeries' => $volumeSeries,
            'chartMax' => $chartMax,
            'chartTicks' => $chartTicks,
            'search' => $search,
            'filterStatus' => $filterStatus,
            'filterPeriod' => $filterPeriod,
            'selectedShipment' => $selectedShipment,
            'assignableCouriers' => $assignableCouriers,
            'cityCodes' => self::CITY_CODES,
        ]);
    }
}
