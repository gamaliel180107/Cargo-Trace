<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Delay Threshold (Hours)
    |--------------------------------------------------------------------------
    |
    | The minimum hours of schedule slippage (Estimated Arrival - Expected Arrival)
    | required before a shipment is officially flagged as delayed (is_delayed = true).
    | Default: 12 hours.
    |
    */
    'delay_threshold_hours' => (float) env('CARGOTRACE_DELAY_THRESHOLD_HOURS', 12.0),

    /*
    |--------------------------------------------------------------------------
    | Delay Severity Classification Brackets
    |--------------------------------------------------------------------------
    |
    | Deterministic categorization of delay hours:
    | - LOW:    0 to 6 hours
    | - MEDIUM: > 6 to 24 hours
    | - HIGH:   > 24 hours
    |
    */
    'severity' => [
        'low_max_hours' => 6.0,
        'medium_max_hours' => 24.0,
    ],

    /*
    |--------------------------------------------------------------------------
    | Shipment Number Prefix & Generator Pattern
    |--------------------------------------------------------------------------
    */
    'shipment_prefix' => env('CARGOTRACE_SHIPMENT_PREFIX', 'CT-SEAEU-'),

    /*
    |--------------------------------------------------------------------------
    | Strict Lifecycle State Machine Transitions
    |--------------------------------------------------------------------------
    |
    | Defines permissible sequential progression for shipments.
    | Terminal states (DELIVERED, CANCELLED) strictly cannot transition to any state.
    |
    */
    'allowed_transitions' => [
        'CREATED' => ['BOOKED', 'CANCELLED'],
        'BOOKED' => ['PICKED_UP', 'CANCELLED'],
        'PICKED_UP' => ['IN_TRANSIT', 'CANCELLED'],
        'IN_TRANSIT' => ['DELIVERED', 'CANCELLED'],
        'DELIVERED' => [], // Strictly immutable terminal state
        'CANCELLED' => [], // Strictly immutable terminal state
    ],

    /*
    |--------------------------------------------------------------------------
    | Terminal Lifecycle States
    |--------------------------------------------------------------------------
    */
    'terminal_statuses' => [
        'DELIVERED',
        'CANCELLED',
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Fallback Delay Reasons
    |--------------------------------------------------------------------------
    */
    'default_reasons' => [
        'generic' => 'Estimated arrival exceeds scheduled expected arrival window.',
        'port_congestion' => 'Terminal berth queue and handling congestion at destination port.',
        'weather_delay' => 'Severe weather conditions and maritime storm rerouting.',
        'customs_hold' => 'Mandatory customs document inspection and regulatory audit.',
    ],
];
