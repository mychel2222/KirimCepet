<?php

namespace Database\Factories;

use App\Models\Courier;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Shipment>
 */
class ShipmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $actualWeight = fake()->randomFloat(2, 0.5, 10);
        $length = fake()->numberBetween(10, 40);
        $width = fake()->numberBetween(10, 35);
        $height = fake()->numberBetween(10, 30);
        $volumetric = Shipment::calculateVolumetric($length, $width, $height);
        $chargeable = Shipment::calculateChargeable($actualWeight, $volumetric);
        $serviceType = fake()->randomElement(['Same Day', 'Next Day', 'Kargo']);
        $rate = match ($serviceType) {
            'Same Day' => 12000,
            'Next Day' => 8000,
            default => 4500,
        };

        return [
            'user_id' => User::factory()->customer(),
            'courier_id' => null,
            'tracking_number' => 'KC'.now()->format('Ymd').fake()->unique()->numerify('######'),
            'sender_name' => fake()->name(),
            'sender_phone' => '0812'.fake()->numerify('########'),
            'sender_address' => fake()->streetAddress(),
            'sender_city' => fake()->randomElement(['Surabaya', 'Sidoarjo', 'Gresik']),
            'recipient_name' => fake()->name(),
            'recipient_phone' => '0857'.fake()->numerify('########'),
            'recipient_address' => fake()->streetAddress(),
            'recipient_city' => fake()->randomElement(['Malang', 'Kediri', 'Jember', 'Batu']),
            'actual_weight' => $actualWeight,
            'length' => $length,
            'width' => $width,
            'height' => $height,
            'volumetric_weight' => $volumetric,
            'chargeable_weight' => $chargeable,
            'service_type' => $serviceType,
            'shipping_cost' => $chargeable * $rate,
            'status' => Shipment::STATUS_DIBUAT,
            'pickup_schedule' => now()->addHours(2),
            'estimated_delivery' => now()->addDay(),
        ];
    }

    /**
     * Associate a courier with the shipment.
     */
    public function withCourier(?Courier $courier = null): static
    {
        return $this->state(fn (array $attributes) => [
            'courier_id' => $courier?->id ?? Courier::factory(),
        ]);
    }
}
