<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCourierRequest;
use App\Http\Requests\Admin\UpdateCourierRequest;
use App\Http\Requests\Admin\UpdateCourierStatusRequest;
use App\Models\Courier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourierController extends Controller
{
    /**
     * Display a paginated list of couriers with search and status filtering.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));

        $query = Courier::withCount(['activeShipments', 'shipments'])
            ->latest('created_at')
            ->latest('id');

        if ($search !== '') {
            $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $likeTerm = "%{$escapedSearch}%";

            $query->where(function ($builder) use ($likeTerm): void {
                $builder->where('name', 'LIKE', $likeTerm)
                    ->orWhere('phone', 'LIKE', $likeTerm)
                    ->orWhere('service_area', 'LIKE', $likeTerm);
            });
        }

        if ($status !== '' && in_array($status, Courier::STATUSES, true)) {
            $query->where('status', $status);
        } else {
            $status = '';
        }

        $couriers = $query->paginate(10)->withQueryString();

        return view('admin.couriers.index', [
            'couriers' => $couriers,
            'search' => $search,
            'selectedStatus' => $status,
            'statuses' => Courier::STATUSES,
        ]);
    }

    /**
     * Show the form for creating a new courier.
     */
    public function create(): View
    {
        return view('admin.couriers.create', [
            'statuses' => Courier::STATUSES,
        ]);
    }

    /**
     * Store a newly created courier in storage.
     */
    public function store(StoreCourierRequest $request): RedirectResponse
    {
        $courier = Courier::create($request->validated());

        return redirect()
            ->route('admin.couriers.index')
            ->with('success', "Kurir {$courier->name} berhasil ditambahkan.");
    }

    /**
     * Show the form for editing the specified courier.
     */
    public function edit(Courier $courier): View
    {
        $courier->loadCount(['activeShipments', 'shipments']);

        return view('admin.couriers.edit', [
            'courier' => $courier,
            'statuses' => Courier::STATUSES,
        ]);
    }

    /**
     * Update the specified courier in storage.
     */
    public function update(UpdateCourierRequest $request, Courier $courier): RedirectResponse
    {
        $validated = $request->validated();

        if ($validated['status'] === Courier::STATUS_TIDAK_AKTIF && $courier->activeShipments()->exists()) {
            return back()
                ->withInput()
                ->with('error', "Kurir {$courier->name} masih memiliki pengiriman aktif sehingga statusnya tidak dapat diubah menjadi Tidak aktif.");
        }

        $courier->update($validated);

        return redirect()
            ->route('admin.couriers.index')
            ->with('success', "Data kurir {$courier->name} berhasil diperbarui.");
    }

    /**
     * Update only the status of the specified courier.
     */
    public function updateStatus(UpdateCourierStatusRequest $request, Courier $courier): RedirectResponse
    {
        $newStatus = $request->validated('status');

        if ($newStatus === Courier::STATUS_TIDAK_AKTIF && $courier->activeShipments()->exists()) {
            return back()->with(
                'error',
                "Kurir {$courier->name} masih memiliki pengiriman aktif sehingga tidak dapat dinonaktifkan."
            );
        }

        $courier->update(['status' => $newStatus]);

        return back()->with('success', "Status kurir {$courier->name} berhasil diperbarui menjadi {$newStatus}.");
    }

    /**
     * Remove the specified courier if it has no shipment history or assignments.
     */
    public function destroy(Courier $courier): RedirectResponse
    {
        if ($courier->shipments()->exists()) {
            return back()->with(
                'error',
                "Kurir {$courier->name} tidak dapat dihapus karena masih memiliki riwayat atau penugasan pengiriman. Ubah status kurir menjadi Tidak aktif sebagai alternatif."
            );
        }

        $courierName = $courier->name;
        $courier->delete();

        return redirect()
            ->route('admin.couriers.index')
            ->with('success', "Data kurir {$courierName} berhasil dihapus.");
    }
}
