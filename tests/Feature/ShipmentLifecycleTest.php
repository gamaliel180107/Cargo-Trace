<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Services\ShipmentService;
use App\Exceptions\InvalidStatusTransitionException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShipmentLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected ShipmentService $shipmentService;
    protected User $operator;
    protected Shipment $shipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->shipmentService = app(ShipmentService::class);

        $this->operator = User::create([
            'name'     => 'Lead Dispatcher',
            'email'    => 'dispatcher@test.com',
            'password' => bcrypt('pass'),
            'role'     => User::ROLE_OPERATOR,
        ]);

        $customer = User::create([
            'name'     => 'Shipper Inc',
            'email'    => 'shipper@test.com',
            'password' => bcrypt('pass'),
            'role'     => User::ROLE_CUSTOMER,
        ]);

        $carrier = Carrier::create(['name' => 'CMA CGM', 'code' => 'CMA-TEST', 'is_active' => true]);
        $origin = Location::create(['name' => 'Jakarta', 'code' => 'IDTPP', 'city' => 'Jakarta', 'country' => 'Indonesia', 'latitude' => -6.1, 'longitude' => 106.8, 'type' => 'port']);
        $destination = Location::create(['name' => 'Hamburg', 'code' => 'DEHAM', 'city' => 'Hamburg', 'country' => 'Germany', 'latitude' => 53.5, 'longitude' => 9.9, 'type' => 'port']);

        $this->shipment = Shipment::create([
            'shipment_number'         => 'CT-CYCLE-100',
            'customer_id'             => $customer->id,
            'carrier_id'              => $carrier->id,
            'origin_location_id'      => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type'              => 'Industrial Machinery',
            'weight_kg'               => 15000.00,
            'expected_departure'      => now()->addDay(),
            'expected_arrival'        => now()->addDays(25),
            'current_status'          => Shipment::STATUS_CREATED,
        ]);
    }

    /**
     * Test valid progressive sequential transitions:
     * CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED
     */
    public function test_valid_sequential_lifecycle_progression(): void
    {
        // 1. CREATED -> BOOKED
        $this->shipmentService->transitionStatus($this->shipment, Shipment::STATUS_BOOKED, [], $this->operator->id);
        $this->assertEquals(Shipment::STATUS_BOOKED, $this->shipment->fresh()->current_status);

        // 2. BOOKED -> PICKED_UP
        $this->shipmentService->transitionStatus($this->shipment, Shipment::STATUS_PICKED_UP, [], $this->operator->id);
        $this->assertEquals(Shipment::STATUS_PICKED_UP, $this->shipment->fresh()->current_status);

        // 3. PICKED_UP -> IN_TRANSIT
        $this->shipmentService->transitionStatus($this->shipment, Shipment::STATUS_IN_TRANSIT, [], $this->operator->id);
        $this->assertEquals(Shipment::STATUS_IN_TRANSIT, $this->shipment->fresh()->current_status);

        // 4. IN_TRANSIT -> DELIVERED
        $this->shipmentService->transitionStatus($this->shipment, Shipment::STATUS_DELIVERED, [], $this->operator->id);
        $this->assertEquals(Shipment::STATUS_DELIVERED, $this->shipment->fresh()->current_status);
    }

    /**
     * Test terminal state lock: DELIVERED cannot transition back to any status.
     */
    public function test_terminal_state_delivered_cannot_be_reverted(): void
    {
        // Advance to DELIVERED
        $this->shipment->update(['current_status' => Shipment::STATUS_DELIVERED]);

        $this->expectException(InvalidStatusTransitionException::class);

        // Attempt illegal rollback to IN_TRANSIT
        $this->shipmentService->transitionStatus($this->shipment, Shipment::STATUS_IN_TRANSIT, [], $this->operator->id);
    }

    /**
     * Test terminal state lock: CANCELLED cannot transition to other statuses.
     */
    public function test_terminal_state_cancelled_cannot_be_reverted(): void
    {
        // Set to CANCELLED
        $this->shipment->update(['current_status' => Shipment::STATUS_CANCELLED]);

        $this->expectException(InvalidStatusTransitionException::class);

        // Attempt illegal rollback to BOOKED
        $this->shipmentService->transitionStatus($this->shipment, Shipment::STATUS_BOOKED, [], $this->operator->id);
    }

    /**
     * Test skipping stages illegally (e.g. CREATED directly to DELIVERED) is rejected.
     */
    public function test_illegal_status_skip_is_rejected(): void
    {
        $this->assertEquals(Shipment::STATUS_CREATED, $this->shipment->current_status);

        $this->expectException(InvalidStatusTransitionException::class);

        // Cannot jump directly from CREATED to DELIVERED
        $this->shipmentService->transitionStatus($this->shipment, Shipment::STATUS_DELIVERED, [], $this->operator->id);
    }
}
