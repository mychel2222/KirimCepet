<?php

namespace Database\Factories;

use App\Models\Courier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Courier>
 */
class CourierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'phone' => '0812'.fake()->numerify('########'),
            'service_area' => fake()->randomElement(['Surabaya', 'Malang', 'Sidoarjo', 'Jember', 'Kediri']),
            'status' => Courier::STATUS_TERSEDIA,
        ];
    }

    /**
     * Indicate that the courier is currently on delivery.
     */
    public function onRoute(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Courier::STATUS_DI_JALAN,
        ]);
    }

    /**
     * Indicate that the courier is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Courier::STATUS_TIDAK_AKTIF,
        ]);
    }
}
