<?php

namespace App\Models;

use Carbon\Carbon;
use Database\Factories\ShipmentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

#[Fillable([
    'user_id',
    'courier_id',
    'tracking_number',
    'sender_name',
    'sender_phone',
    'sender_address',
    'sender_city',
    'recipient_name',
    'recipient_phone',
    'recipient_address',
    'recipient_city',
    'actual_weight',
    'length',
    'width',
    'height',
    'volumetric_weight',
    'chargeable_weight',
    'service_type',
    'shipping_cost',
    'status',
    'pickup_schedule',
    'estimated_delivery',
])]
class Shipment extends Model
{
    /** @use HasFactory<ShipmentFactory> */
    use HasFactory;

    public const STATUS_DIBUAT = 'DIBUAT';

    public const STATUS_DIJEMPUT = 'DIJEMPUT';

    public const STATUS_TRANSIT = 'TRANSIT';

    public const STATUS_DIANTAR = 'DIANTAR';

    public const STATUS_DITERIMA = 'DITERIMA';

    public const STATUS_SEQUENCE = [
        self::STATUS_DIBUAT => 1,
        self::STATUS_DIJEMPUT => 2,
        self::STATUS_TRANSIT => 3,
        self::STATUS_DIANTAR => 4,
        self::STATUS_DITERIMA => 5,
    ];

    public const STATUSES = [
        self::STATUS_DIBUAT,
        self::STATUS_DIJEMPUT,
        self::STATUS_TRANSIT,
        self::STATUS_DIANTAR,
        self::STATUS_DITERIMA,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'actual_weight' => 'decimal:2',
            'length' => 'decimal:2',
            'width' => 'decimal:2',
            'height' => 'decimal:2',
            'volumetric_weight' => 'decimal:2',
            'chargeable_weight' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'pickup_schedule' => 'datetime',
            'estimated_delivery' => 'datetime',
        ];
    }

    /**
     * Get the customer account that owns this shipment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the courier assigned to this shipment.
     */
    public function courier(): BelongsTo
    {
        return $this->belongsTo(Courier::class);
    }

    /**
     * Get the chronological status history logs for this shipment.
     */
    public function logs(): HasMany
    {
        return $this->hasMany(ShipmentLog::class)
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc');
    }

    /**
     * Calculate volumetric weight: (length * width * height) / 6000.
     */
    public static function calculateVolumetric(float $length, float $width, float $height): float
    {
        return round(($length * $width * $height) / 6000, 2);
    }

    /**
     * Calculate chargeable weight rounded up from the greater of actual and volumetric weights.
     */
    public static function calculateChargeable(float $actualWeight, float $volumetricWeight): float
    {
        return (float) ceil(max($actualWeight, $volumetricWeight));
    }

    /**
     * Generate a unique tracking number with format KC + YYYYMMDD + 6-digit sequence.
     */
    public static function generateTrackingNumber(): string
    {
        $prefix = 'KC'.Carbon::now()->format('Ymd');

        return DB::transaction(function () use ($prefix): string {
            $latest = self::where('tracking_number', 'LIKE', "{$prefix}%")
                ->lockForUpdate()
                ->orderBy('tracking_number', 'desc')
                ->first();

            $sequence = 1;
            if ($latest && preg_match('/^KC\d{8}(\d{6})$/', $latest->tracking_number, $matches)) {
                $sequence = (int) $matches[1] + 1;
            }

            return $prefix.str_pad((string) $sequence, 6, '0', STR_PAD_LEFT);
        });
    }

    /**
     * Determine whether transitioning to the target status is the exact next step.
     */
    public function canTransitionTo(string $newStatus): bool
    {
        $currentRank = self::STATUS_SEQUENCE[$this->status] ?? 0;
        $nextRank = self::STATUS_SEQUENCE[$newStatus] ?? 0;

        return $nextRank === ($currentRank + 1);
    }

    /**
     * Get the next allowed status in the workflow, or null if already delivered.
     */
    public function getNextStatus(): ?string
    {
        $currentRank = self::STATUS_SEQUENCE[$this->status] ?? 0;

        foreach (self::STATUS_SEQUENCE as $status => $rank) {
            if ($rank === $currentRank + 1) {
                return $status;
            }
        }

        return null;
    }

    /**
     * Determine whether the shipment has reached its final delivered status.
     */
    public function isDelivered(): bool
    {
        return $this->status === self::STATUS_DITERIMA;
    }
}
