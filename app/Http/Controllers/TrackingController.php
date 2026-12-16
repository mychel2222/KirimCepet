<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    /**
     * Display the public package tracking search page.
     */
    public function index(): View
    {
        return view('tracking.index');
    }

    /**
     * Search for a shipment by tracking number and render its tracking details.
     */
    public function search(Request $request): View
    {
        $validated = $request->validate([
            'tracking_number' => ['required', 'string', 'max:50'],
        ]);

        $shipment = Shipment::query()
            ->where('tracking_number', strtoupper(trim($validated['tracking_number'])))
            ->with([
                'logs' => function ($query) {
                    $query->with('updater')
                        ->orderBy('created_at')
                        ->orderBy('id');
                },
            ])
            ->first();

        return view('tracking.detail', compact('shipment'));
    }
}
