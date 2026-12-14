<?php

namespace App\Models;

use Database\Factories\CourierFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'phone', 'service_area', 'status'])]
class Courier extends Model
{
    /** @use HasFactory<CourierFactory> */
    use HasFactory;

    public const STATUS_TERSEDIA = 'Tersedia';

    public const STATUS_DI_JALAN = 'Di jalan';

    public const STATUS_TIDAK_AKTIF = 'Tidak aktif';

    public const STATUSES = [
        self::STATUS_TERSEDIA,
        self::STATUS_DI_JALAN,
        self::STATUS_TIDAK_AKTIF,
    ];

    /**
     * Get all shipments assigned to this courier.
     */
    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    /**
     * Get active (undelivered) shipments assigned to this courier.
     */
    public function activeShipments(): HasMany
    {
        return $this->hasMany(Shipment::class)
            ->where('status', '!=', Shipment::STATUS_DITERIMA);
    }

    /**
     * Determine whether the courier is active and eligible for assignment.
     */
    public function isAssignable(): bool
    {
        return in_array($this->status, [self::STATUS_TERSEDIA, self::STATUS_DI_JALAN], true);
    }
}
