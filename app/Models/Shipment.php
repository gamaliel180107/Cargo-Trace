<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Shipment extends Model
{
    use HasFactory;

    public const STATUS_CREATED = 'CREATED';
    public const STATUS_BOOKED = 'BOOKED';
    public const STATUS_PICKED_UP = 'PICKED_UP';
    public const STATUS_IN_TRANSIT = 'IN_TRANSIT';
    public const STATUS_DELIVERED = 'DELIVERED';
    public const STATUS_CANCELLED = 'CANCELLED';

    public const SEVERITY_LOW = 'LOW';
    public const SEVERITY_MEDIUM = 'MEDIUM';
    public const SEVERITY_HIGH = 'HIGH';

    // Pickup & Multiphase Statuses
    public const PICKUP_WAITING_PAYMENT = 'WAITING_PAYMENT';
    public const PICKUP_PAID_WAITING_DISPATCH = 'PAID_WAITING_DISPATCH';
    public const PICKUP_COURIER_DISPATCHED = 'COURIER_DISPATCHED';
    public const PICKUP_ARRIVED_AT_HUB = 'ARRIVED_AT_HUB';
    public const PICKUP_WAITING_PHASE2_PAYMENT = 'WAITING_PHASE2_PAYMENT';
    public const PICKUP_PAID_PHASE2_WAITING_VESSEL = 'PAID_PHASE2_WAITING_VESSEL';
    public const PICKUP_INTERNATIONAL_IN_TRANSIT = 'INTERNATIONAL_IN_TRANSIT';
    public const PICKUP_COMPLETED = 'COMPLETED';

    protected $fillable = [
        'shipment_number',
        'customer_id',
        'sender_name',
        'sender_email',
        'sender_city',
        'carrier_id',
        'origin_location_id',
        'destination_location_id',
        'receiver_name',
        'destination_address',
        'cargo_type',
        'item_quantity',
        'weight_kg',
        'volume_cbm',
        'distance_km',
        'rate_per_km',
        'phase1_cost',
        'phase1_paid',
        'phase1_paid_at',
        'is_international',
        'closest_port_name',
        'vessel_name',
        'voyage_code',
        'phase2_cost',
        'phase2_paid',
        'phase2_paid_at',
        'pickup_status',
        'expected_departure',
        'expected_arrival',
        'estimated_arrival',
        'current_status',
        'is_delayed',
        'delay_hours',
        'delay_severity',
        'delay_reason',
    ];

    protected $casts = [
        'item_quantity' => 'integer',
        'weight_kg' => 'decimal:2',
        'volume_cbm' => 'decimal:2',
        'distance_km' => 'decimal:2',
        'rate_per_km' => 'decimal:2',
        'phase1_cost' => 'decimal:2',
        'phase1_paid' => 'boolean',
        'phase1_paid_at' => 'datetime',
        'is_international' => 'boolean',
        'phase2_cost' => 'decimal:2',
        'phase2_paid' => 'boolean',
        'phase2_paid_at' => 'datetime',
        'expected_departure' => 'datetime',
        'expected_arrival' => 'datetime',
        'estimated_arrival' => 'datetime',
        'is_delayed' => 'boolean',
        'delay_hours' => 'decimal:2',
    ];

    /**
     * Customer user who owns this shipment.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Carrier transporting this shipment.
     */
    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class);
    }

    /**
     * Origin node/location.
     */
    public function originLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'origin_location_id');
    }

    /**
     * Final destination node/location.
     */
    public function destinationLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'destination_location_id');
    }

    /**
     * Line items / packages inside this shipment.
     */
    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    /**
     * Chronological tracking events.
     */
    public function trackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class)->orderBy('event_time', 'asc');
    }

    /**
     * Latest tracking event checkpoint.
     */
    public function latestTrackingEvent(): HasOne
    {
        return $this->hasOne(TrackingEvent::class)->latestOfMany('event_time');
    }

    /**
     * Operational exceptions raised for this shipment.
     */
    public function exceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class)->orderBy('detected_at', 'desc');
    }

    /**
     * Notifications triggered by this shipment's events.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Check if shipment is in a terminal lifecycle state (DELIVERED or CANCELLED).
     */
    public function isTerminal(): bool
    {
        return in_array($this->current_status, [self::STATUS_DELIVERED, self::STATUS_CANCELLED], true);
    }
}
