<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PickupAndMultiphaseTest extends TestCase
{
    use RefreshDatabase;

    protected User $customer;
    protected User $operator;
    protected User $admin;
    protected Location $origin;
    protected Location $dest;
    protected Carrier $carrier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::create([
            'name' => 'Budi Customer',
            'email' => 'customer@test.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->operator = User::create([
            'name' => 'Operator Lapangan',
            'email' => 'operator@test.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_OPERATOR,
        ]);

        $this->admin = User::create([
            'name' => 'Admin Gudang',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_ADMIN,
        ]);

        $this->origin = Location::create([
            'name' => 'Tanjung Priok',
            'code' => 'IDTPP',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'latitude' => -6.1,
            'longitude' => 106.8,
            'type' => Location::TYPE_PORT,
        ]);

        $this->dest = Location::create([
            'name' => 'Port of Rotterdam',
            'code' => 'NLRTM',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'latitude' => 51.9,
            'longitude' => 4.4,
            'type' => Location::TYPE_PORT,
        ]);

        $this->carrier = Carrier::create([
            'name' => 'Maersk Line',
            'code' => 'MSK',
            'is_active' => true,
        ]);
    }

    public function test_customer_can_view_pickup_form(): void
    {
        $response = $this->actingAs($this->customer)->withSession(['locale' => 'id'])->get(route('pickup.create'));

        $response->assertStatus(200);
        $response->assertSee('Formulir Pengantaran & Penjemputan Barang');
        $response->assertSee('Rp 1.500');
    }

    public function test_customer_submits_pickup_request_with_correct_distance_pricing(): void
    {
        $payload = [
            'sender_name' => 'Budi Santoso',
            'sender_email' => 'budi@santoso.com',
            'sender_city' => 'Jakarta Barat',
            'cargo_type' => 'Pakaian Tekstil',
            'item_quantity' => 10,
            'weight_kg' => 25.5,
            'distance_km' => 20.0,
            'is_international' => 1,
            'destination_location_id' => $this->dest->id,
            'receiver_name' => 'Van Den Berg Logistics',
            'destination_address' => 'Maasvlakte 2, Haven 9200, Rotterdam',
        ];

        $response = $this->actingAs($this->customer)->post(route('pickup.store'), $payload);

        $this->assertDatabaseHas('shipments', [
            'customer_id' => $this->customer->id,
            'sender_name' => 'Budi Santoso',
            'receiver_name' => 'Van Den Berg Logistics',
            'destination_address' => 'Maasvlakte 2, Haven 9200, Rotterdam',
            'distance_km' => 20.0,
            'rate_per_km' => 1500.0,
            'phase1_cost' => 30000.0, // 20 km * 1500
            'phase1_paid' => false,
            'pickup_status' => Shipment::PICKUP_WAITING_PAYMENT,
            'is_international' => true,
        ]);

        $shipment = Shipment::where('sender_name', 'Budi Santoso')->first();
        $response->assertRedirect(route('pickup.payment', $shipment->id));
    }

    public function test_customer_can_pay_phase1_and_notifies_staff(): void
    {
        $shipment = Shipment::create([
            'shipment_number' => 'CT-TEST-001',
            'customer_id' => $this->customer->id,
            'sender_name' => 'Budi Santoso',
            'sender_email' => 'budi@santoso.com',
            'sender_city' => 'Jakarta Barat',
            'carrier_id' => $this->carrier->id,
            'origin_location_id' => $this->origin->id,
            'destination_location_id' => $this->dest->id,
            'cargo_type' => 'Elektronik',
            'weight_kg' => 10,
            'distance_km' => 10,
            'rate_per_km' => 1500,
            'phase1_cost' => 15000,
            'phase1_paid' => false,
            'pickup_status' => Shipment::PICKUP_WAITING_PAYMENT,
            'current_status' => Shipment::STATUS_CREATED,
            'expected_departure' => now()->addDays(1),
            'expected_arrival' => now()->addDays(5),
            'estimated_arrival' => now()->addDays(5),
            'is_delayed' => false,
            'delay_hours' => 0,
            'is_international' => true,
            'phase2_cost' => 2500000,
        ]);

        $response = $this->actingAs($this->customer)->post(route('pickup.payPhase1', $shipment->id));

        $response->assertRedirect(route('pickup.payment', $shipment->id));

        $shipment->refresh();
        $this->assertTrue($shipment->phase1_paid);
        $this->assertEquals(Shipment::PICKUP_PAID_WAITING_DISPATCH, $shipment->pickup_status);

        // Check notification for Operator
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->operator->id,
            'shipment_id' => $shipment->id,
        ]);
    }

    public function test_operator_can_dispatch_courier_car(): void
    {
        $shipment = Shipment::create([
            'shipment_number' => 'CT-TEST-002',
            'customer_id' => $this->customer->id,
            'sender_name' => 'Siti Rahma',
            'sender_email' => 'siti@rahma.com',
            'sender_city' => 'Jakarta Pusat',
            'carrier_id' => $this->carrier->id,
            'origin_location_id' => $this->origin->id,
            'destination_location_id' => $this->dest->id,
            'cargo_type' => 'Garmen',
            'weight_kg' => 20,
            'distance_km' => 15,
            'rate_per_km' => 1500,
            'phase1_cost' => 22500,
            'phase1_paid' => true,
            'phase1_paid_at' => now(),
            'pickup_status' => Shipment::PICKUP_PAID_WAITING_DISPATCH,
            'current_status' => Shipment::STATUS_CREATED,
            'expected_departure' => now()->addDays(1),
            'expected_arrival' => now()->addDays(5),
            'estimated_arrival' => now()->addDays(5),
            'is_delayed' => false,
            'delay_hours' => 0,
            'is_international' => true,
            'phase2_cost' => 2500000,
        ]);

        $response = $this->actingAs($this->operator)->post(route('pickup.dispatchCourier', $shipment->id));

        $response->assertSessionHas('success');

        $shipment->refresh();
        $this->assertEquals(Shipment::PICKUP_COURIER_DISPATCHED, $shipment->pickup_status);
        $this->assertEquals(Shipment::STATUS_BOOKED, $shipment->current_status);

        // Check tracking event created
        $this->assertDatabaseHas('tracking_events', [
            'shipment_id' => $shipment->id,
            'status' => Shipment::STATUS_BOOKED,
        ]);
    }

    public function test_operator_confirms_hub_arrival_and_transitions_to_phase2(): void
    {
        $shipment = Shipment::create([
            'shipment_number' => 'CT-TEST-003',
            'customer_id' => $this->customer->id,
            'sender_name' => 'Ahmad Faisal',
            'carrier_id' => $this->carrier->id,
            'origin_location_id' => $this->origin->id,
            'destination_location_id' => $this->dest->id,
            'cargo_type' => 'Sparepart',
            'weight_kg' => 50,
            'distance_km' => 10,
            'rate_per_km' => 1500,
            'phase1_cost' => 15000,
            'phase1_paid' => true,
            'phase1_paid_at' => now(),
            'pickup_status' => Shipment::PICKUP_COURIER_DISPATCHED,
            'current_status' => Shipment::STATUS_BOOKED,
            'expected_departure' => now()->addDays(1),
            'expected_arrival' => now()->addDays(14),
            'estimated_arrival' => now()->addDays(14),
            'is_delayed' => false,
            'delay_hours' => 0,
            'is_international' => true,
            'phase2_cost' => 2500000,
            'phase2_paid' => false,
        ]);

        $response = $this->actingAs($this->operator)->post(route('pickup.confirmArrivedHub', $shipment->id));

        $response->assertSessionHas('success');

        $shipment->refresh();
        $this->assertEquals(Shipment::PICKUP_WAITING_PHASE2_PAYMENT, $shipment->pickup_status);
        $this->assertEquals(Shipment::STATUS_PICKED_UP, $shipment->current_status);

        // Notification to customer for Phase 2
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->customer->id,
            'shipment_id' => $shipment->id,
        ]);
    }

    public function test_customer_pays_phase2_and_operator_assigns_vessel(): void
    {
        $shipment = Shipment::create([
            'shipment_number' => 'CT-TEST-004',
            'customer_id' => $this->customer->id,
            'sender_name' => 'Ahmad Faisal',
            'sender_city' => 'Jakarta Barat',
            'closest_port_name' => 'Port of Tanjung Priok (Jakarta, IDTPP)',
            'carrier_id' => $this->carrier->id,
            'origin_location_id' => $this->origin->id,
            'destination_location_id' => $this->dest->id,
            'cargo_type' => 'Sparepart',
            'weight_kg' => 50,
            'distance_km' => 10,
            'rate_per_km' => 1500,
            'phase1_cost' => 15000,
            'phase1_paid' => true,
            'is_international' => true,
            'phase2_cost' => 2500000,
            'phase2_paid' => false,
            'pickup_status' => Shipment::PICKUP_WAITING_PHASE2_PAYMENT,
            'current_status' => Shipment::STATUS_PICKED_UP,
            'expected_departure' => now()->addDays(1),
            'expected_arrival' => now()->addDays(14),
            'estimated_arrival' => now()->addDays(14),
            'is_delayed' => false,
            'delay_hours' => 0,
        ]);

        // Customer pays Phase 2
        $response = $this->actingAs($this->customer)->post(route('pickup.payPhase2', $shipment->id));
        $response->assertRedirect(route('pickup.payment', $shipment->id));

        $shipment->refresh();
        $this->assertTrue($shipment->phase2_paid);
        $this->assertEquals(Shipment::PICKUP_PAID_PHASE2_WAITING_VESSEL, $shipment->pickup_status);

        // Operator assigns vessel
        $assignResponse = $this->actingAs($this->operator)->post(route('pickup.assignVessel', $shipment->id), [
            'carrier_id' => $this->carrier->id,
            'vessel_name' => 'MV Maersk Mc-Kinney Moller',
            'voyage_code' => 'VOY-2026-EU01',
        ]);

        $assignResponse->assertSessionHas('success');

        $shipment->refresh();
        $this->assertEquals(Shipment::PICKUP_INTERNATIONAL_IN_TRANSIT, $shipment->pickup_status);
        $this->assertEquals(Shipment::STATUS_IN_TRANSIT, $shipment->current_status);
        $this->assertEquals('MV Maersk Mc-Kinney Moller', $shipment->vessel_name);
        $this->assertEquals('VOY-2026-EU01', $shipment->voyage_code);

        // Check tracking event: Ship sailing
        $this->assertDatabaseHas('tracking_events', [
            'shipment_id' => $shipment->id,
            'status' => Shipment::STATUS_IN_TRANSIT,
        ]);
    }

    public function test_closest_port_auto_detected_for_surabaya(): void
    {
        $payload = [
            'sender_name' => 'Surabaya Merchant',
            'sender_email' => 'sby@merchant.com',
            'sender_city' => 'Surabaya Gubeng',
            'cargo_type' => 'Furnitur Kayu',
            'item_quantity' => 5,
            'weight_kg' => 100,
            'distance_km' => 15.0,
            'is_international' => 1,
            'destination_location_id' => $this->dest->id,
        ];

        $response = $this->actingAs($this->customer)->post(route('pickup.store'), $payload);
        $response->assertRedirect();

        $shipment = Shipment::where('sender_name', 'Surabaya Merchant')->first();
        $this->assertNotNull($shipment);
        $this->assertStringContainsString('Tanjung Perak', $shipment->closest_port_name);
    }

    public function test_operator_and_admin_can_access_queue(): void
    {
        $response = $this->actingAs($this->operator)->withSession(['locale' => 'id'])->get(route('operator.queue'));
        $response->assertStatus(200);
        $response->assertSee('Antrean');

        $adminResponse = $this->actingAs($this->admin)->withSession(['locale' => 'id'])->get(route('operator.queue'));
        $adminResponse->assertStatus(200);

        // Customer cannot access operator queue
        $custResponse = $this->actingAs($this->customer)->get(route('operator.queue'));
        $custResponse->assertStatus(403);
    }

    public function test_admin_can_access_finance_report(): void
    {
        // Admin access
        $response = $this->actingAs($this->admin)->withSession(['locale' => 'id'])->get(route('admin.finance'));
        $response->assertStatus(200);
        $response->assertSee('Buku Kas');
        $response->assertSee('Total Kas Masuk');

        // Operator and Customer cannot access finance report
        $opResponse = $this->actingAs($this->operator)->get(route('admin.finance'));
        $opResponse->assertStatus(403);

        $custResponse = $this->actingAs($this->customer)->get(route('admin.finance'));
        $custResponse->assertStatus(403);
    }
}
