<?php

namespace Database\Seeders;

use App\Models\Courier;
use Illuminate\Database\Seeder;

class CourierSeeder extends Seeder
{
    /**
     * Seed initial couriers for shipment assignment (read-only in PR 2; managed in PR 3).
     */
    public function run(): void
    {
        $couriers = [
            [
                'name' => 'Arif Rahman',
                'phone' => '081270011001',
                'service_area' => 'Surabaya',
                'status' => Courier::STATUS_DI_JALAN,
            ],
            [
                'name' => 'Dewi Anggraini',
                'phone' => '081270011002',
                'service_area' => 'Malang',
                'status' => Courier::STATUS_DI_JALAN,
            ],
            [
                'name' => 'Satria Wibowo',
                'phone' => '081270011003',
                'service_area' => 'Jember',
                'status' => Courier::STATUS_TERSEDIA,
            ],
            [
                'name' => 'Rama Aditya',
                'phone' => '081270011004',
                'service_area' => 'Sidoarjo',
                'status' => Courier::STATUS_TERSEDIA,
            ],
            [
                'name' => 'Putri Anjani',
                'phone' => '081270011005',
                'service_area' => 'Kediri',
                'status' => Courier::STATUS_TIDAK_AKTIF,
            ],
        ];

        foreach ($couriers as $courier) {
            Courier::firstOrCreate(
                ['phone' => $courier['phone']],
                $courier
            );
        }
    }
}
