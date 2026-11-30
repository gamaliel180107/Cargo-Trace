<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\ShipmentException;
use App\Models\Notification;
use App\Services\TrackingService;
use App\Services\ExceptionService;
use App\Exceptions\InvalidTrackingEventException;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackingAndExceptionTest extends TestCase
{
    use RefreshDatabase;

    protected TrackingService $trackingService;
    protected ExceptionService $exceptionService;
    protected User $operator;
    protected User $customer;
    protected Shipment $shipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->trackingService = app(TrackingService::class);
        $this->exceptionService = app(ExceptionService::class);

        $this->operator = User::create(['name' => 'Operator 1', 'email' => 'op1@test.com', 'password' => bcrypt('pass'), 'role' => User::ROLE_OPERATOR]);
        $this->customer = User::create(['name' => 'Customer 1', 'email' => 'cust1@test.com', 'password' => bcrypt('pass'), 'role' => User::ROLE_CUSTOMER]);

        $carrier = Carrier::create(['name' => 'Ocean Network Express', 'code' => 'ONE-TEST', 'is_active' => true]);
        $origin = Location::create(['name' => 'Bangkok Port', 'code' => 'THLCH', 'city' => 'Bangkok', 'country' => 'Thailand', 'latitude' => 13.0, 'longitude' => 100.8, 'type' => 'port']);
        $destination = Location::create(['name' => 'Le Havre Port', 'code' => 'FRLEH', 'city' => 'Le Havre', 'country' => 'France', 'latitude' => 49.4, 'longitude' => 0.1, 'type' => 'port']);

        $this->shipment = Shipment::create([
            'shipment_number'         => 'CT-TRACK-001',
            'customer_id'             => $this->customer->id,
            'carrier_id'              => $carrier->id,
            'origin_location_id'      => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type'              => 'Consumer Electronics',
            'weight_kg'               => 8000,
            'expected_departure'      => Carbon::now()->subDays(10),
            'expected_arrival'        => Carbon::now()->addDays(15),
            'current_status'          => Shipment::STATUS_CREATED,
        ]);
    }

    /**
     * Test historical tracking events are append-only and do not overwrite older events.
     */
    public function test_tracking_events_are_append_only(): void
    {
        // Event 1 (Created)
        $this->trackingService->addTrackingEvent($this->shipment, [
            'status'        => Shipment::STATUS_BOOKED,
            'event_time'    => Carbon::now()->subDays(9),
            'location_name' => 'Bangkok Origin Terminal',
            'description'   => 'Container booked and sealed',
        ], $this->operator->id);

        // Event 2 (Picked Up)
        $this->trackingService->addTrackingEvent($this->shipment, [
            'status'        => Shipment::STATUS_PICKED_UP,
            'event_time'    => Carbon::now()->subDays(8),
            'location_name' => 'Laem Chabang Terminal C2',
            'description'   => 'Loaded onto cargo vessel',
        ], $this->operator->id);

        // Event 3 (In Transit)
        $this->trackingService->addTrackingEvent($this->shipment, [
            'status'        => Shipment::STATUS_IN_TRANSIT,
            'event_time'    => Carbon::now()->subDays(5),
            'location_name' => 'Strait of Malacca Checkpoint',
            'description'   => 'Vessel cruising underway',
        ], $this->operator->id);

        // Verify all 3 events exist historically
        $events = $this->shipment->trackingEvents()->orderBy('event_time')->get();
        $this->assertCount(3, $events);
        $this->assertEquals('Bangkok Origin Terminal', $events[0]->location_name);
        $this->assertEquals('Laem Chabang Terminal C2', $events[1]->location_name);
        $this->assertEquals('Strait of Malacca Checkpoint', $events[2]->location_name);

        // Shipment status progressed to latest
        $this->assertEquals(Shipment::STATUS_IN_TRANSIT, $this->shipment->fresh()->current_status);
    }

    /**
     * Test validation that event_time cannot be earlier than the latest recorded checkpoint.
     */
    public function test_event_time_chronological_sequence_enforcement(): void
    {
        $time1 = Carbon::now()->subDays(3);
        $this->trackingService->addTrackingEvent($this->shipment, [
            'status'        => Shipment::STATUS_BOOKED,
            'event_time'    => $time1,
            'location_name' => 'Checkpoint 1',
            'description'   => 'Event at time 1',
        ], $this->operator->id);

        // Attempting to log an event with earlier timestamp (4 days ago)
        $earlierTime = Carbon::now()->subDays(4);

        $this->expectException(InvalidTrackingEventException::class);

        $this->trackingService->addTrackingEvent($this->shipment, [
            'status'        => Shipment::STATUS_PICKED_UP,
            'event_time'    => $earlierTime,
            'location_name' => 'Illegal Retroactive Checkpoint',
            'description'   => 'Should fail validation',
        ], $this->operator->id);
    }

    /**
     * Test reporting and resolving operational exceptions.
     */
    public function test_exception_lifecycle_and_customer_notification(): void
    {
        // 1. Report Exception
        $exception = $this->exceptionService->reportException($this->shipment, [
            'exception_type'     => 'CUSTOMS_HOLD',
            'severity'           => 'HIGH',
            'description'        => 'Customs hold at transit port for cargo manifest audit',
            'delay_hours_impact' => 24.0,
        ], $this->operator->id);

        $this->assertEquals('OPEN', $exception->status);
        $this->assertEquals('CUSTOMS_HOLD', $exception->exception_type);

        // Verify customer received in-app notification
        $this->assertDatabaseHas('notifications', [
            'user_id'     => $this->customer->id,
            'shipment_id' => $this->shipment->id,
            'is_read'     => false,
        ]);

        // Verify audit log created
        $this->assertDatabaseHas('audit_logs', [
            'action'      => 'EXCEPTION_REPORTED',
            'entity_id'   => $exception->id,
        ]);

        // 2. Resolve Exception
        $resolved = $this->exceptionService->resolveException(
            $exception,
            'Inspection completed, clearance documentation released by customs commissioner',
            $this->operator->id
        );

        $this->assertEquals('RESOLVED', $resolved->status);
        $this->assertNotNull($resolved->resolved_at);
        $this->assertEquals($this->operator->id, $resolved->resolved_by);

        // Verify audit log for resolution
        $this->assertDatabaseHas('audit_logs', [
            'action'    => 'EXCEPTION_RESOLVED',
            'entity_id' => $exception->id,
        ]);
    }
}
