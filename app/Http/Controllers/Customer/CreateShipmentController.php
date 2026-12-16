<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CreateShipmentRequest;
use App\Models\Shipment;
use App\Models\ShipmentLog;
use App\Services\ShippingRateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CreateShipmentController extends Controller
{
    public function __construct(private readonly ShippingRateService $shippingRateService) {}

    /**
     * Display the dedicated create shipment form for the authenticated customer.
     */
    public function create(): View
    {
        return view('customer.shipments.create', [
            'services' => ShippingRateService::SERVICES,
        ]);
    }

    /**
     * Validate, calculate shipping cost server-side, and persist the shipment with initial log.
     */
    public function store(CreateShipmentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $length = round((float) $validated['length'], 2);
        $width = round((float) $validated['width'], 2);
        $height = round((float) $validated['height'], 2);
        $serviceType = $validated['service_type'];

        $calculation = $this->shippingRateService->calculate(
            (float) $validated['actual_weight'],
            $length,
            $width,
            $height,
            $serviceType
        );

        $shipment = DB::transaction(function () use ($user, $validated, $length, $width, $height, $serviceType, $calculation): Shipment {
            $trackingNumber = Shipment::generateTrackingNumber();

            $created = Shipment::create([
                'user_id' => $user->id,
                'courier_id' => null,
                'tracking_number' => $trackingNumber,
                'sender_name' => trim($validated['sender_name']),
                'sender_phone' => trim($validated['sender_phone']),
                'sender_address' => trim($validated['sender_address']),
                'sender_city' => trim($validated['sender_city']),
                'recipient_name' => trim($validated['recipient_name']),
                'recipient_phone' => trim($validated['recipient_phone']),
                'recipient_address' => trim($validated['recipient_address']),
                'recipient_city' => trim($validated['recipient_city']),
                'actual_weight' => $calculation['actual_weight'],
                'length' => $length,
                'width' => $width,
                'height' => $height,
                'volumetric_weight' => $calculation['volumetric_weight'],
                'chargeable_weight' => $calculation['chargeable_weight'],
                'service_type' => $serviceType,
                'shipping_cost' => $calculation['shipping_cost'],
                'status' => Shipment::STATUS_DIBUAT,
                'pickup_schedule' => null,
            ]);

            ShipmentLog::create([
                'shipment_id' => $created->id,
                'status' => Shipment::STATUS_DIBUAT,
                'location' => $created->sender_city,
                'description' => 'Pengiriman berhasil dibuat dan menunggu proses penjemputan.',
                'updated_by' => null,
            ]);

            return $created;
        });

        return redirect()
            ->route('customer.pengiriman.create')
            ->with('shipment_created', [
                'tracking_number' => $shipment->tracking_number,
                'service_type' => $shipment->service_type,
                'chargeable_weight' => $shipment->chargeable_weight,
                'shipping_cost' => $shipment->shipping_cost,
            ]);
    }
}
