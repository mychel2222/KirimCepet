<?php

namespace Database\Seeders;

use App\Models\Courier;
use App\Models\Shipment;
use App\Models\ShipmentLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ShipmentSeeder extends Seeder
{
    /**
     * Seed sample shipments and status history logs for admin shipment management testing.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            CourierSeeder::class,
        ]);

        $admin = User::where('email', 'admin@kirimcepat.id')->first();

        $customer = User::where('email', 'rizky@kirimcepat.id')->first();
        if (! $customer) {
            $customer = new User([
                'name' => 'Rizky Pratama',
                'email' => 'rizky@kirimcepat.id',
                'password' => Hash::make('Pelanggan@KirimCepat2026'),
            ]);
            $customer->forceFill([
                'role' => User::ROLE_CUSTOMER,
                'email_verified_at' => now(),
            ])->save();
        }

        $courierDewi = Courier::where('phone', '081270011002')->first();
        $courierArif = Courier::where('phone', '081270011001')->first();

        $shipment1 = Shipment::firstOrCreate(
            ['tracking_number' => 'KC20261117000128'],
            [
                'user_id' => $customer->id,
                'courier_id' => $courierDewi?->id,
                'sender_name' => 'Rizky Pratama',
                'sender_phone' => '081234567890',
                'sender_address' => 'Jl. Raya Darmo No. 28',
                'sender_city' => 'Surabaya',
                'recipient_name' => 'Nadia Putri',
                'recipient_phone' => '085723456789',
                'recipient_address' => 'Jl. Ijen No. 15, Klojen, 65111',
                'recipient_city' => 'Malang',
                'actual_weight' => 1.40,
                'length' => 30.00,
                'width' => 20.00,
                'height' => 20.00,
                'volumetric_weight' => 2.00,
                'chargeable_weight' => 2.00,
                'service_type' => 'Next Day',
                'shipping_cost' => 16000.00,
                'status' => Shipment::STATUS_DIANTAR,
                'pickup_schedule' => Carbon::parse('2026-11-17 10:00:00'),
                'estimated_delivery' => Carbon::parse('2026-11-18 17:00:00'),
            ]
        );

        if ($shipment1->logs()->count() === 0) {
            $logs1 = [
                [
                    'status' => Shipment::STATUS_DIBUAT,
                    'location' => 'Surabaya',
                    'description' => 'Pesanan berhasil dibuat oleh pengirim.',
                    'updated_by' => $admin?->id,
                    'created_at' => Carbon::parse('2026-11-17 08:15:00'),
                ],
                [
                    'status' => Shipment::STATUS_DIJEMPUT,
                    'location' => 'Surabaya',
                    'description' => 'Paket dijemput di Surabaya oleh Arif Rahman.',
                    'updated_by' => $admin?->id,
                    'created_at' => Carbon::parse('2026-11-17 10:20:00'),
                ],
                [
                    'status' => Shipment::STATUS_TRANSIT,
                    'location' => 'Hub Malang',
                    'description' => 'Paket tiba di hub Malang dan siap dikirim.',
                    'updated_by' => $admin?->id,
                    'created_at' => Carbon::parse('2026-11-17 18:45:00'),
                ],
                [
                    'status' => Shipment::STATUS_DIANTAR,
                    'location' => 'Malang',
                    'description' => 'Dewi Anggraini sedang mengantar ke penerima.',
                    'updated_by' => $admin?->id,
                    'created_at' => Carbon::parse('2026-11-18 08:30:00'),
                ],
            ];

            foreach ($logs1 as $log) {
                $entry = new ShipmentLog($log);
                $entry->shipment_id = $shipment1->id;
                $entry->created_at = $log['created_at'];
                $entry->updated_at = $log['created_at'];
                $entry->save();
            }
        }

        $shipment2 = Shipment::firstOrCreate(
            ['tracking_number' => 'KC20261118000132'],
            [
                'user_id' => $customer->id,
                'courier_id' => null,
                'sender_name' => 'Rizky Pratama',
                'sender_phone' => '081234567890',
                'sender_address' => 'Jl. Raya Darmo No. 28',
                'sender_city' => 'Surabaya',
                'recipient_name' => 'Dimas Saputra',
                'recipient_phone' => '081299887766',
                'recipient_address' => 'Jl. Pahlawan No. 4, Sidoarjo',
                'recipient_city' => 'Sidoarjo',
                'actual_weight' => 1.00,
                'length' => 15.00,
                'width' => 15.00,
                'height' => 10.00,
                'volumetric_weight' => 0.38,
                'chargeable_weight' => 1.00,
                'service_type' => 'Next Day',
                'shipping_cost' => 8000.00,
                'status' => Shipment::STATUS_DIBUAT,
                'pickup_schedule' => Carbon::parse('2026-11-18 13:00:00'),
                'estimated_delivery' => Carbon::parse('2026-11-19 17:00:00'),
            ]
        );

        if ($shipment2->logs()->count() === 0) {
            ShipmentLog::create([
                'shipment_id' => $shipment2->id,
                'status' => Shipment::STATUS_DIBUAT,
                'location' => 'Surabaya',
                'description' => 'Pesanan berhasil dibuat oleh pengirim.',
                'updated_by' => $admin?->id,
            ]);
        }

        $shipment3 = Shipment::firstOrCreate(
            ['tracking_number' => 'KC20261117000129'],
            [
                'user_id' => $customer->id,
                'courier_id' => $courierArif?->id,
                'sender_name' => 'Rizky Pratama',
                'sender_phone' => '081234567890',
                'sender_address' => 'Jl. Raya Darmo No. 28',
                'sender_city' => 'Surabaya',
                'recipient_name' => 'Fajar Hidayat',
                'recipient_phone' => '082144556677',
                'recipient_address' => 'Jl. Gajah Mada No. 12, Kaliwates, Jember',
                'recipient_city' => 'Jember',
                'actual_weight' => 3.50,
                'length' => 35.00,
                'width' => 25.00,
                'height' => 20.00,
                'volumetric_weight' => 2.92,
                'chargeable_weight' => 4.00,
                'service_type' => 'Next Day',
                'shipping_cost' => 36000.00,
                'status' => Shipment::STATUS_TRANSIT,
                'pickup_schedule' => Carbon::parse('2026-11-17 09:00:00'),
                'estimated_delivery' => Carbon::parse('2026-11-18 18:00:00'),
            ]
        );

        if ($shipment3->logs()->count() === 0) {
            ShipmentLog::create([
                'shipment_id' => $shipment3->id,
                'status' => Shipment::STATUS_DIBUAT,
                'location' => 'Surabaya',
                'description' => 'Pesanan berhasil dibuat oleh pengirim.',
                'updated_by' => $admin?->id,
            ]);
            ShipmentLog::create([
                'shipment_id' => $shipment3->id,
                'status' => Shipment::STATUS_DIJEMPUT,
                'location' => 'Surabaya',
                'description' => 'Paket telah dijemput oleh Arif Rahman.',
                'updated_by' => $admin?->id,
            ]);
            ShipmentLog::create([
                'shipment_id' => $shipment3->id,
                'status' => Shipment::STATUS_TRANSIT,
                'location' => 'Hub Jember',
                'description' => 'Paket tiba di hub Jember dan menunggu kurir pengantaran.',
                'updated_by' => $admin?->id,
            ]);
        }
    }
}
