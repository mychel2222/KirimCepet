<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Seed the initial administrator account.
     */
    public function run(): void
    {
        $initialPassword = env('ADMIN_INITIAL_PASSWORD') ?: 'Admin@KirimCepat2026';

        $admin = User::where('email', 'admin@kirimcepat.id')->first();

        if (! $admin) {
            $admin = new User([
                'name' => 'Admin Operasional',
                'email' => 'admin@kirimcepat.id',
                'password' => Hash::make($initialPassword),
            ]);

            $admin->forceFill([
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ])->save();
        }
    }
}
