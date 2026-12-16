<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * East Java destination cities mapped to base tariff per kg (IDR).
     *
     * @var array<string, int>
     */
    public const EAST_JAVA_TARIFFS = [
        'Surabaya' => 8000,
        'Sidoarjo' => 8000,
        'Gresik' => 8000,
        'Malang' => 8000,
        'Batu' => 9000,
        'Mojokerto' => 9000,
        'Pasuruan' => 9000,
        'Lamongan' => 9000,
        'Probolinggo' => 10000,
        'Jombang' => 10000,
        'Kediri' => 12000,
        'Blitar' => 12000,
        'Tulungagung' => 12000,
        'Nganjuk' => 12000,
        'Tuban' => 12000,
        'Bojonegoro' => 12000,
        'Lumajang' => 12000,
        'Bangkalan' => 10000,
        'Sampang' => 12000,
        'Pamekasan' => 13000,
        'Sumenep' => 14000,
        'Madiun' => 14000,
        'Ponorogo' => 14000,
        'Ngawi' => 14000,
        'Magetan' => 14000,
        'Trenggalek' => 14000,
        'Pacitan' => 15000,
        'Jember' => 18000,
        'Bondowoso' => 18000,
        'Situbondo' => 18000,
        'Banyuwangi' => 20000,
    ];

    /**
     * Display the customer dashboard with KPIs, create-shipment workspace, tracking timeline, and history.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $search = trim((string) $request->query('search', ''));
        $status = strtoupper(trim((string) $request->query('status', '')));
        $requestedTrack = trim((string) $request->query('track', ''));

        $baseQuery = Shipment::query()->where('user_id', $user->id);

        $totalCount = (clone $baseQuery)->count();
        $completedCount = (clone $baseQuery)->where('status', Shipment::STATUS_DITERIMA)->count();
        $activeCount = $totalCount - $completedCount;

        // Determine which shipment is highlighted in "Pantau paketmu"
        $trackedShipment = null;
        if ($requestedTrack !== '') {
            $trackedShipment = (clone $baseQuery)
                ->with(['logs', 'courier'])
                ->where('tracking_number', $requestedTrack)
                ->first();
        }

        if (! $trackedShipment) {
            $trackedShipment = (clone $baseQuery)
                ->with(['logs', 'courier'])
                ->where('status', '!=', Shipment::STATUS_DITERIMA)
                ->latest('created_at')
                ->latest('id')
                ->first();
        }

        if (! $trackedShipment) {
            $trackedShipment = (clone $baseQuery)
                ->with(['logs', 'courier'])
                ->latest('created_at')
                ->latest('id')
                ->first();
        }

        // Paginated history table strictly scoped to current customer
        $historyQuery = (clone $baseQuery)
            ->with(['logs', 'courier'])
            ->latest('created_at')
            ->latest('id');

        if ($search !== '') {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $likeTerm = "%{$escaped}%";

            $historyQuery->where(function ($builder) use ($likeTerm): void {
                $builder->where('tracking_number', 'LIKE', $likeTerm)
                    ->orWhere('recipient_name', 'LIKE', $likeTerm)
                    ->orWhere('recipient_city', 'LIKE', $likeTerm);
            });
        }

        if ($status !== '' && in_array($status, Shipment::STATUSES, true)) {
            $historyQuery->where('status', $status);
        } else {
            $status = '';
        }

        $shipments = $historyQuery->paginate(5)->withQueryString();

        $firstName = trim(explode(' ', trim($user->name))[0] ?? $user->name);
        $formattedDate = Carbon::now()->locale('id')->translatedFormat('l, j F Y');

        return view('customer.dashboard', [
            'user' => $user,
            'firstName' => $firstName,
            'formattedDate' => $formattedDate,
            'activeCount' => $activeCount,
            'completedCount' => $completedCount,
            'totalCount' => $totalCount,
            'trackedShipment' => $trackedShipment,
            'shipments' => $shipments,
            'search' => $search,
            'selectedStatus' => $status,
            'statuses' => Shipment::STATUSES,
            'cityTariffs' => self::EAST_JAVA_TARIFFS,
        ]);
    }
}
