<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('courier_id')
                ->nullable()
                ->constrained('couriers')
                ->nullOnDelete();
            $table->string('tracking_number')->unique();

            // Data pengirim
            $table->string('sender_name');
            $table->string('sender_phone', 20);
            $table->text('sender_address');
            $table->string('sender_city');

            // Data penerima
            $table->string('recipient_name');
            $table->string('recipient_phone', 20);
            $table->text('recipient_address');
            $table->string('recipient_city');

            // Detail paket
            $table->decimal('actual_weight', 10, 2);
            $table->decimal('length', 10, 2);
            $table->decimal('width', 10, 2);
            $table->decimal('height', 10, 2);
            $table->decimal('volumetric_weight', 10, 2);
            $table->decimal('chargeable_weight', 10, 2);

            // Layanan dan biaya
            $table->string('service_type');
            $table->decimal('shipping_cost', 12, 2);

            // Status dan jadwal
            $table->string('status', 30)->default('DIBUAT');
            $table->dateTime('pickup_schedule')->nullable();
            $table->dateTime('estimated_delivery')->nullable();

            $table->timestamps();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
