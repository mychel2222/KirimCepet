<?php

namespace App\Models;

use Database\Factories\ShipmentLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['shipment_id', 'status', 'location', 'description', 'updated_by'])]
class ShipmentLog extends Model
{
    /** @use HasFactory<ShipmentLogFactory> */
    use HasFactory;

    /**
     * Get the shipment associated with this log entry.
     */
    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    /**
     * Get the administrator or user who recorded this status change.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
