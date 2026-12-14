<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use App\Models\Shipment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the Admin operational dashboard with real-time database statistics and recent shipments.
     */
    public function __invoke(): View
    {
        $statusCountsRaw = Shipment::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [];
        foreach (Shipment::STATUSES as $status) {
            $statusCounts[$status] = (int) ($statusCountsRaw[$status] ?? 0);
        }

        $totalShipments = array_sum($statusCounts);

        $todayShipments = Shipment::query()
            ->whereBetween('created_at', [Carbon::today()->startOfDay(), Carbon::today()->endOfDay()])
            ->count();

        $courierCountsRaw = Courier::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $availableCouriers = (int) ($courierCountsRaw[Courier::STATUS_TERSEDIA] ?? 0);
        $onRouteCouriers = (int) ($courierCountsRaw[Courier::STATUS_DI_JALAN] ?? 0);
        $activeCouriers = $availableCouriers + $onRouteCouriers;

        $recentShipments = Shipment::query()
            ->with(['courier', 'user'])
            ->latest('created_at')
            ->latest('id')
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'totalShipments' => $totalShipments,
            'statusCounts' => $statusCounts,
            'todayShipments' => $todayShipments,
            'activeCouriers' => $activeCouriers,
            'availableCouriers' => $availableCouriers,
            'onRouteCouriers' => $onRouteCouriers,
            'recentShipments' => $recentShipments,
        ]);
    }
}
