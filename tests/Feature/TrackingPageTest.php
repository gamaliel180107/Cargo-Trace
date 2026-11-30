<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TrackingPageTest extends TestCase
{
    use RefreshDatabase;

    protected User $customerA;
    protected User $customerB;
    protected Shipment $shipmentA;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customerA = User::create([
            'name'     => 'Customer Alpha',
            'email'    => 'alpha@test.com',
            'password' => bcrypt('password123'),
            'role'     => User::ROLE_CUSTOMER,
        ]);

        $this->customerB = User::create([
            'name'     => 'Customer Beta',
            'email'    => 'beta@test.com',
            'password' => bcrypt('password123'),
            'role'     => User::ROLE_CUSTOMER,
        ]);

        $carrier = Carrier::create([
            'name' => 'Maersk Line',
            'code' => 'MSK',
        ]);

        $origin = Location::create([
            'name'      => 'Port of Singapore',
            'code'      => 'SGSIN',
            'city'      => 'Singapore',
            'country'   => 'Singapore',
            'latitude'  => 1.290270,
            'longitude' => 103.851959,
            'type'      => 'port',
        ]);

        $destination = Location::create([
            'name'      => 'Port of Rotterdam',
            'code'      => 'NLRTM',
            'city'      => 'Rotterdam',
            'country'   => 'Netherlands',
            'latitude'  => 51.924420,
            'longitude' => 4.477733,
            'type'      => 'port',
        ]);

        $this->shipmentA = Shipment::create([
            'shipment_number'         => 'CT-TEST-0001',
            'customer_id'             => $this->customerA->id,
            'carrier_id'              => $carrier->id,
            'origin_location_id'      => $origin->id,
            'destination_location_id' => $destination->id,
            'cargo_type'              => 'Electronic Components',
            'weight_kg'               => 12000.00,
            'expected_departure'      => now()->subDays(5),
            'expected_arrival'        => now()->addDays(15),
            'current_status'          => Shipment::STATUS_IN_TRANSIT,
        ]);
    }

    public function test_authenticated_user_can_access_tracking_page()
    {
        $response = $this->actingAs($this->customerA)->get(route('tracking.index'));

        $response->assertStatus(200);
        $response->assertSee('CT-TEST-0001');
    }

    public function test_customer_can_track_own_shipment()
    {
        $response = $this->actingAs($this->customerA)->get(route('tracking.index', [
            'number' => 'CT-TEST-0001',
        ]));

        $response->assertStatus(200);
        $response->assertSee('CT-TEST-0001');
        $response->assertSee('Electronic Components');
        $response->assertSee('leafletGlobalMap');
    }

    public function test_customer_cannot_track_other_customer_shipment()
    {
        $response = $this->actingAs($this->customerB)->get(route('tracking.index', [
            'number' => 'CT-TEST-0001',
        ]));

        $response->assertStatus(200);
        $response->assertDontSee('leafletGlobalMap');
    }

    public function test_non_existent_shipment_shows_error()
    {
        $response = $this->actingAs($this->customerA)->get(route('tracking.index', [
            'number' => 'CT-NON-EXISTENT',
        ]));

        $response->assertStatus(200);
        $response->assertDontSee('trackingMap');
    }
}
