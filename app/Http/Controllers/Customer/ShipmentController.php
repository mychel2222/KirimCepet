<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreShipmentRequest;
use App\Models\Shipment;
use App\Models\ShipmentLog;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ShipmentController extends Controller
{
    /**
     * Store a newly created shipment for the authenticated customer.
     */
    public function store(StoreShipmentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $senderCity = $this->resolveSenderCity(
            $validated['sender_city'] ?? null,
            $validated['sender_address']
        );

        $recipientCity = $validated['recipient_city'];
        $actualWeight = round((float) $validated['actual_weight'], 2);
        $length = round((float) $validated['length'], 2);
        $width = round((float) $validated['width'], 2);
        $height = round((float) $validated['height'], 2);

        $volumetricWeight = Shipment::calculateVolumetric($length, $width, $height);
        $chargeableWeight = Shipment::calculateChargeable($actualWeight, $volumetricWeight);

        $tariffPerKg = DashboardController::EAST_JAVA_TARIFFS[$recipientCity] ?? 8000;
        $shippingCost = $chargeableWeight * $tariffPerKg;

        $shipment = DB::transaction(function () use (
            $user,
            $validated,
            $senderCity,
            $recipientCity,
            $actualWeight,
            $length,
            $width,
            $height,
            $volumetricWeight,
            $chargeableWeight,
            $shippingCost
        ): Shipment {
            $trackingNumber = Shipment::generateTrackingNumber();

            $created = Shipment::create([
                'user_id' => $user->id,
                'tracking_number' => $trackingNumber,
                'sender_name' => $validated['sender_name'],
                'sender_phone' => $validated['sender_phone'],
                'sender_address' => $validated['sender_address'],
                'sender_city' => $senderCity,
                'recipient_name' => $validated['recipient_name'],
                'recipient_phone' => $validated['recipient_phone'],
                'recipient_address' => $validated['recipient_address'],
                'recipient_city' => $recipientCity,
                'actual_weight' => $actualWeight,
                'length' => $length,
                'width' => $width,
                'height' => $height,
                'volumetric_weight' => $volumetricWeight,
                'chargeable_weight' => $chargeableWeight,
                'service_type' => 'Next Day',
                'shipping_cost' => $shippingCost,
                'status' => Shipment::STATUS_DIBUAT,
                'pickup_schedule' => Carbon::now()->addHours(2),
                'estimated_delivery' => Carbon::now()->addDay(),
            ]);

            ShipmentLog::create([
                'shipment_id' => $created->id,
                'status' => Shipment::STATUS_DIBUAT,
                'location' => $senderCity,
                'description' => 'Pengiriman dibuat dan menunggu penjemputan kurir.',
                'updated_by' => $user->id,
            ]);

            return $created;
        });

        return redirect()
            ->route('customer.dashboard', ['track' => $shipment->tracking_number])
            ->with('status', "Pengiriman {$shipment->tracking_number} berhasil dibuat dengan estimasi ongkir Rp".number_format((float) $shipment->shipping_cost, 0, ',', '.').'.');
    }

    /**
     * Infer sender city from explicit input or pickup address, defaulting to Surabaya.
     */
    private function resolveSenderCity(?string $explicitCity, string $address): string
    {
        $explicitCity = trim((string) $explicitCity);
        if ($explicitCity !== '' && array_key_exists($explicitCity, DashboardController::EAST_JAVA_TARIFFS)) {
            return $explicitCity;
        }

        foreach (array_keys(DashboardController::EAST_JAVA_TARIFFS) as $city) {
            if (stripos($address, $city) !== false) {
                return $city;
            }
        }

        return 'Surabaya';
    }
}
