<?php

namespace App\Services;

use App\Models\Shipment;
use InvalidArgumentException;

class ShippingRateService
{
    public const SERVICE_REGULER = 'Reguler';

    public const SERVICE_EXPRESS = 'Express';

    public const SERVICE_SAME_DAY = 'Same Day';

    /**
     * Supported service types mapped to their per-kg tariff (IDR) and description.
     *
     * @var array<string, array{rate: int, label: string, description: string}>
     */
    public const SERVICES = [
        self::SERVICE_REGULER => [
            'rate' => 8000,
            'label' => 'Reguler',
            'description' => 'Layanan standar ekonomis untuk pengiriman antarkota.',
        ],
        self::SERVICE_EXPRESS => [
            'rate' => 12000,
            'label' => 'Express',
            'description' => 'Prioritas pengiriman lebih cepat untuk kebutuhan mendesak.',
        ],
        self::SERVICE_SAME_DAY => [
            'rate' => 15000,
            'label' => 'Same Day',
            'description' => 'Pengiriman kilat dengan prioritas penjemputan segera.',
        ],
    ];

    /**
     * Get the list of allowed service type names.
     *
     * @return list<string>
     */
    public static function allowedServices(): array
    {
        return array_keys(self::SERVICES);
    }

    /**
     * Get the tariff per kg (IDR) for a given service type.
     */
    public static function rateForService(string $serviceType): int
    {
        if (! array_key_exists($serviceType, self::SERVICES)) {
            throw new InvalidArgumentException("Layanan pengiriman '{$serviceType}' tidak valid.");
        }

        return self::SERVICES[$serviceType]['rate'];
    }

    /**
     * Calculate volumetric weight, chargeable weight, rate, and total shipping cost.
     *
     * @return array{
     *     actual_weight: float,
     *     volumetric_weight: float,
     *     chargeable_weight: float,
     *     rate_per_kg: int,
     *     shipping_cost: float
     * }
     */
    public function calculate(
        float $actualWeight,
        float $length,
        float $width,
        float $height,
        string $serviceType
    ): array {
        $normalizedWeight = round($actualWeight, 2);
        $volumetricWeight = Shipment::calculateVolumetric($length, $width, $height);
        $chargeableWeight = Shipment::calculateChargeable($normalizedWeight, $volumetricWeight);
        $ratePerKg = self::rateForService($serviceType);
        $shippingCost = round($chargeableWeight * $ratePerKg, 2);

        return [
            'actual_weight' => $normalizedWeight,
            'volumetric_weight' => $volumetricWeight,
            'chargeable_weight' => $chargeableWeight,
            'rate_per_kg' => $ratePerKg,
            'shipping_cost' => $shippingCost,
        ];
    }
}
