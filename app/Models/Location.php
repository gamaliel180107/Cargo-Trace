<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;

    public const TYPE_PORT = 'port';
    public const TYPE_AIRPORT = 'airport';
    public const TYPE_WAREHOUSE = 'warehouse';
    public const TYPE_HUB = 'hub';

    protected $fillable = [
        'name',
        'code',
        'city',
        'country',
        'latitude',
        'longitude',
        'type',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    /**
     * Shipments departing from this location.
     */
    public function originShipments(): HasMany
    {
        return $this->hasMany(Shipment::class, 'origin_location_id');
    }

    /**
     * Shipments arriving at this location.
     */
    public function destinationShipments(): HasMany
    {
        return $this->hasMany(Shipment::class, 'destination_location_id');
    }

    /**
     * Checkpoint tracking events logged at this location.
     */
    public function trackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class);
    }
}
