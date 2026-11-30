<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ShipmentAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $operator;
    protected User $customerA;
    protected User $customerB;
    protected Carrier $carrier;
    protected Location $origin;
    protected Location $destination;
    protected Shipment $shipmentA;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name'     => 'System Admin',
            'email'    => 'admin@test.com',
            'password' => bcrypt('pass'),
            'role'     => User::ROLE_ADMIN,
        ]);

        $this->operator = User::create([
            'name'     => 'Port Operator',
            'email'    => 'op@test.com',
            'password' => bcrypt('pass'),
            'role'     => User::ROLE_OPERATOR,
        ]);

        $this->customerA = User::create([
            'name'     => 'Customer Alpha',
            'email'    => 'alpha@test.com',
            'password' => bcrypt('pass'),
            'role'     => User::ROLE_CUSTOMER,
        ]);

        $this->customerB = User::create([
            'name'     => 'Customer Beta',
            'email'    => 'beta@test.com',
            'password' => bcrypt('pass'),
            'role'     => User::ROLE_CUSTOMER,
        ]);

        $this->carrier = Carrier::create([
            'name'      => 'Maersk Line',
            'code'      => 'MSK-TEST',
            'is_active' => true,
        ]);

        $this->origin = Location::create([
            'name'      => 'Port of Singapore',
            'code'      => 'SGSIN',
            'city'      => 'Singapore',
            'country'   => 'Singapore',
            'latitude'  => 1.2842,
            'longitude' => 103.8010,
            'type'      => 'port',
        ]);

        $this->destination = Location::create([
            'name'      => 'Port of Rotterdam',
            'code'      => 'NLRTM',
            'city'      => 'Rotterdam',
            'country'   => 'Netherlands',
            'latitude'  => 51.9547,
            'longitude' => 4.1481,
            'type'      => 'port',
        ]);

        $this->shipmentA = Shipment::create([
            'shipment_number'         => 'CT-AUTH-001',
            'customer_id'             => $this->customerA->id,
            'carrier_id'              => $this->carrier->id,
            'origin_location_id'      => $this->origin->id,
            'destination_location_id' => $this->destination->id,
            'cargo_type'              => 'Electronics',
            'weight_kg'               => 12000.00,
            'expected_departure'      => now()->addDay(),
            'expected_arrival'        => now()->addDays(20),
            'current_status'          => Shipment::STATUS_CREATED,
        ]);
    }

    /**
     * Customer B is strictly forbidden (403) from accessing Customer A's shipment.
     */
    public function test_customer_cannot_view_other_customers_shipment(): void
    {
        Sanctum::actingAs($this->customerB);

        $response = $this->getJson("/api/shipments/{$this->shipmentA->id}");

        $response->assertStatus(403);
    }

    /**
     * Customer B is strictly forbidden (403) from updating Customer A's shipment.
     */
    public function test_customer_cannot_update_other_customers_shipment(): void
    {
        Sanctum::actingAs($this->customerB);

        $response = $this->putJson("/api/shipments/{$this->shipmentA->id}", [
            'cargo_type' => 'Tampered Cargo',
        ]);

        $response->assertStatus(403);
    }

    /**
     * Customer A can view their own shipment.
     */
    public function test_customer_can_view_own_shipment(): void
    {
        Sanctum::actingAs($this->customerA);

        $response = $this->getJson("/api/shipments/{$this->shipmentA->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.shipment_number', 'CT-AUTH-001');
    }

    /**
     * Logistics Operator can view all operational shipments.
     */
    public function test_operator_can_view_and_update_shipments(): void
    {
        Sanctum::actingAs($this->operator);

        $responseView = $this->getJson("/api/shipments/{$this->shipmentA->id}");
        $responseView->assertStatus(200);

        $responseUpdate = $this->putJson("/api/shipments/{$this->shipmentA->id}", [
            'cargo_type' => 'High-Precision Electronic Sensors',
        ]);
        $responseUpdate->assertStatus(200)
            ->assertJsonPath('data.cargo_type', 'High-Precision Electronic Sensors');
    }

    /**
     * Admin has universal superuser access.
     */
    public function test_admin_has_full_access(): void
    {
        Sanctum::actingAs($this->admin);

        $response = $this->getJson("/api/shipments/{$this->shipmentA->id}");
        $response->assertStatus(200);

        $responseDelete = $this->deleteJson("/api/shipments/{$this->shipmentA->id}");
        $responseDelete->assertStatus(200);

        $this->assertDatabaseMissing('shipments', ['id' => $this->shipmentA->id]);
    }

    /**
     * Customer dashboard does not show charts.
     */
    public function test_customer_does_not_see_charts_on_dashboard(): void
    {
        $response = $this->actingAs($this->customerA)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertDontSee('statusChart');
        $response->assertDontSee('carrierChart');
    }

    /**
     * Admin and Operator dashboard shows charts.
     */
    public function test_admin_and_operator_see_charts_on_dashboard(): void
    {
        $responseAdmin = $this->actingAs($this->admin)->get(route('dashboard'));
        $responseAdmin->assertStatus(200);
        $responseAdmin->assertSee('statusChart');
        $responseAdmin->assertSee('carrierChart');

        $responseOperator = $this->actingAs($this->operator)->get(route('dashboard'));
        $responseOperator->assertStatus(200);
        $responseOperator->assertSee('statusChart');
        $responseOperator->assertSee('carrierChart');
    }
}
