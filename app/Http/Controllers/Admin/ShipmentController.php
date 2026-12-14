<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssignShipmentCourierRequest;
use App\Http\Requests\Admin\UpdateShipmentStatusRequest;
use App\Models\Courier;
use App\Models\Shipment;
use App\Models\ShipmentLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    /**
     * Display a paginated list of all shipments with search and status filters.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = strtoupper(trim((string) $request->query('status', '')));

        $query = Shipment::with(['courier', 'user'])
            ->latest('created_at')
            ->latest('id');

        if ($search !== '') {
            $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $likeTerm = "%{$escapedSearch}%";

            $query->where(function ($builder) use ($likeTerm): void {
                $builder->where('tracking_number', 'LIKE', $likeTerm)
                    ->orWhere('sender_name', 'LIKE', $likeTerm)
                    ->orWhere('recipient_name', 'LIKE', $likeTerm);
            });
        }

        if ($status !== '' && in_array($status, Shipment::STATUSES, true)) {
            $query->where('status', $status);
        } else {
            $status = '';
        }

        $shipments = $query->paginate(10)->withQueryString();

        return view('admin.shipments.index', [
            'shipments' => $shipments,
            'search' => $search,
            'selectedStatus' => $status,
            'statuses' => Shipment::STATUSES,
        ]);
    }

    /**
     * Display complete details, status timeline, and management forms for a shipment.
     */
    public function show(Shipment $shipment): View
    {
        $shipment->load(['courier', 'user', 'logs.updater']);

        $assignableCouriers = Courier::whereIn('status', [
            Courier::STATUS_TERSEDIA,
            Courier::STATUS_DI_JALAN,
        ])
            ->orderBy('name')
            ->get();

        $nextStatus = $shipment->getNextStatus();
        $requiresCourierForNextStep = $nextStatus === Shipment::STATUS_DIANTAR && is_null($shipment->courier_id);

        return view('admin.shipments.show', [
            'shipment' => $shipment,
            'assignableCouriers' => $assignableCouriers,
            'nextStatus' => $nextStatus,
            'requiresCourierForNextStep' => $requiresCourierForNextStep,
            'statuses' => Shipment::STATUSES,
        ]);
    }

    /**
     * Advance shipment status sequentially and log the admin who performed the change.
     */
    public function updateStatus(UpdateShipmentStatusRequest $request, Shipment $shipment): RedirectResponse
    {
        $validated = $request->validated();
        $newStatus = $validated['status'];

        if (! $shipment->canTransitionTo($newStatus)) {
            return back()
                ->withErrors([
                    'status' => "Status tidak dapat diubah dari {$shipment->status} ke {$newStatus}. Alur status harus berurutan: DIBUAT -> DIJEMPUT -> TRANSIT -> DIANTAR -> DITERIMA.",
                ])
                ->withInput();
        }

        if ($newStatus === Shipment::STATUS_DIANTAR && is_null($shipment->courier_id)) {
            return back()
                ->withErrors([
                    'status' => "Tugaskan kurir terlebih dahulu sebelum mengubah status resi {$shipment->tracking_number} menjadi DIANTAR.",
                ])
                ->withInput();
        }

        DB::transaction(function () use ($shipment, $newStatus, $validated, $request): void {
            $shipment->update(['status' => $newStatus]);

            $description = trim((string) ($validated['description'] ?? ''));
            if ($description === '') {
                $description = $this->defaultStatusDescription($newStatus);
            }

            ShipmentLog::create([
                'shipment_id' => $shipment->id,
                'status' => $newStatus,
                'location' => $validated['location'],
                'description' => $description,
                'updated_by' => $request->user()->id,
            ]);
        });

        return back()->with('success', "Status pengiriman {$shipment->tracking_number} berhasil diperbarui menjadi {$newStatus}.");
    }

    /**
     * Assign or replace the courier handling a shipment.
     */
    public function assignCourier(AssignShipmentCourierRequest $request, Shipment $shipment): RedirectResponse
    {
        if ($shipment->isDelivered()) {
            return back()->withErrors([
                'courier_id' => 'Pengiriman yang sudah berstatus DITERIMA tidak dapat diubah penugasan kurirnya.',
            ]);
        }

        $courier = Courier::findOrFail($request->validated('courier_id'));

        if (! $courier->isAssignable()) {
            return back()->withErrors([
                'courier_id' => "Kurir {$courier->name} sedang berstatus {$courier->status} dan tidak dapat ditugaskan.",
            ]);
        }

        if ((int) $shipment->courier_id === (int) $courier->id) {
            return back()->with('success', "Kurir {$courier->name} sudah ditugaskan untuk resi {$shipment->tracking_number}.");
        }

        DB::transaction(function () use ($shipment, $courier, $request): void {
            $previousCourier = $shipment->courier;
            $shipment->update(['courier_id' => $courier->id]);

            $description = $previousCourier
                ? "Kurir diganti dari {$previousCourier->name} ke {$courier->name} ({$courier->phone})."
                : "Kurir ditugaskan: {$courier->name} ({$courier->phone}).";

            ShipmentLog::create([
                'shipment_id' => $shipment->id,
                'status' => $shipment->status,
                'location' => $courier->service_area ?: 'Hub Operasional',
                'description' => $description,
                'updated_by' => $request->user()->id,
            ]);
        });

        return back()->with('success', "Kurir {$courier->name} berhasil ditugaskan untuk resi {$shipment->tracking_number}.");
    }

    /**
     * Provide a default log description when admin leaves description blank.
     */
    private function defaultStatusDescription(string $status): string
    {
        return match ($status) {
            Shipment::STATUS_DIJEMPUT => 'Paket telah dijemput dari alamat pengirim.',
            Shipment::STATUS_TRANSIT => 'Paket sedang dalam proses transit antar-hub.',
            Shipment::STATUS_DIANTAR => 'Paket sedang dibawa kurir menuju alamat penerima.',
            Shipment::STATUS_DITERIMA => 'Paket telah diterima di alamat tujuan.',
            default => 'Status pengiriman diperbarui oleh administrator.',
        };
    }
}
