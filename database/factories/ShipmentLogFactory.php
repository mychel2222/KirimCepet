<?php

namespace Database\Factories;

use App\Models\Shipment;
use App\Models\ShipmentLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ShipmentLog>
 */
class ShipmentLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'shipment_id' => Shipment::factory(),
            'status' => Shipment::STATUS_DIBUAT,
            'location' => 'Surabaya',
            'description' => 'Pesanan berhasil dibuat oleh pengirim.',
            'updated_by' => User::factory()->admin(),
        ];
    }
}
