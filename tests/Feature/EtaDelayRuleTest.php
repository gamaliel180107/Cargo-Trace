<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Services\EtaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EtaDelayRuleTest extends TestCase
{
    use RefreshDatabase;

    protected EtaService $etaService;
    protected Shipment $shipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->etaService = app(EtaService::class);

        $user = User::create(['name' => 'Demo User', 'email' => 'demo@test.com', 'password' => bcrypt('pass'), 'role' => User::ROLE_CUSTOMER]);
        $carrier = Carrier::create(['name' => 'Hapag-Lloyd', 'code' => 'HAPAG-TEST', 'is_active' => true]);
        $loc1 = Location::create(['name' => 'Origin', 'code' => 'OR1', 'city' => 'Singapore', 'country' => 'Singapore', 'latitude' => 1.3, 'longitude' => 103.8, 'type' => 'port']);
        $loc2 = Location::create(['name' => 'Dest', 'code' => 'DE1', 'city' => 'Rotterdam', 'country' => 'Netherlands', 'latitude' => 51.9, 'longitude' => 4.1, 'type' => 'port']);

        $this->shipment = Shipment::create([
            'shipment_number'         => 'CT-ETA-001',
            'customer_id'             => $user->id,
            'carrier_id'              => $carrier->id,
            'origin_location_id'      => $loc1->id,
            'destination_location_id' => $loc2->id,
            'cargo_type'              => 'Auto Parts',
            'weight_kg'               => 10000,
            'expected_departure'      => Carbon::now()->subDays(5),
            'expected_arrival'        => Carbon::now()->addDays(10), // Base Expected Arrival
            'estimated_arrival'       => Carbon::now()->addDays(10),
            'current_status'          => Shipment::STATUS_IN_TRANSIT,
        ]);
    }

    /**
     * Test on-time shipment (Estimated Arrival <= Expected Arrival).
     */
    public function test_on_time_shipment_is_not_delayed(): void
    {
        $this->etaService->evaluateDelay($this->shipment);

        $this->assertFalse($this->shipment->fresh()->is_delayed);
        $this->assertEquals(0.00, (float) $this->shipment->fresh()->delay_hours);
        $this->assertNull($this->shipment->fresh()->delay_severity);
    }

    /**
     * Test LOW severity classification (0 to 6 hours delay).
     */
    public function test_low_severity_delay_classification(): void
    {
        // Slipped by 5 hours (< 6 hours -> LOW severity)
        $newEta = Carbon::parse($this->shipment->expected_arrival)->addHours(5);

        $this->etaService->evaluateDelay($this->shipment, $newEta, 'Slight queue at port approach');

        $fresh = $this->shipment->fresh();
        $this->assertEquals(5.00, (float) $fresh->delay_hours);
        $this->assertEquals(Shipment::SEVERITY_LOW, $fresh->delay_severity);
    }

    /**
     * Test MEDIUM severity classification (>6 to 24 hours delay).
     */
    public function test_medium_severity_delay_classification(): void
    {
        // Slipped by 18 hours (> 6 and <= 24 hours -> MEDIUM severity)
        $newEta = Carbon::parse($this->shipment->expected_arrival)->addHours(18);

        $this->etaService->evaluateDelay($this->shipment, $newEta, 'Rough sea navigation slowdown');

        $fresh = $this->shipment->fresh();
        $this->assertEquals(18.00, (float) $fresh->delay_hours);
        $this->assertEquals(Shipment::SEVERITY_MEDIUM, $fresh->delay_severity);
    }

    /**
     * Test HIGH severity classification (>24 hours delay).
     */
    public function test_high_severity_delay_classification(): void
    {
        // Slipped by 48 hours (> 24 hours -> HIGH severity)
        $newEta = Carbon::parse($this->shipment->expected_arrival)->addHours(48);

        $this->etaService->evaluateDelay($this->shipment, $newEta, 'Port congestion and berth closure');

        $fresh = $this->shipment->fresh();
        $this->assertEquals(48.00, (float) $fresh->delay_hours);
        $this->assertEquals(Shipment::SEVERITY_HIGH, $fresh->delay_severity);
        $this->assertTrue($fresh->is_delayed);
    }

    /**
     * Test delay threshold enforcement from config (12 hours).
     */
    public function test_delay_threshold_enforcement(): void
    {
        config(['cargotrace.delay_threshold_hours' => 12.0]);

        // 8 hours delay is below 12 hours threshold -> is_delayed is false
        $newEtaUnder = Carbon::parse($this->shipment->expected_arrival)->addHours(8);
        $this->etaService->evaluateDelay($this->shipment, $newEtaUnder);
        $this->assertFalse($this->shipment->fresh()->is_delayed);

        // 14 hours delay exceeds 12 hours threshold -> is_delayed is true
        $newEtaOver = Carbon::parse($this->shipment->expected_arrival)->addHours(14);
        $this->etaService->evaluateDelay($this->shipment, $newEtaOver);
        $this->assertTrue($this->shipment->fresh()->is_delayed);
    }
}
