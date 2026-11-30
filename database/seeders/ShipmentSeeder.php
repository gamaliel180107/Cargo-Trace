<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\ShipmentException;
use App\Models\Notification;
use App\Models\AuditLog;
use Carbon\Carbon;

class ShipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds 10 realistic shipments along the Southeast Asia -> Europe corridor
     * with comprehensive items, tracking events, exceptions, notifications, and audit logs.
     */
    public function run(): void
    {
        // Fetch Users
        $admin = User::where('role', User::ROLE_ADMIN)->first();
        $op1 = User::where('email', 'operator1@cargotrace.com')->first();
        $op2 = User::where('email', 'operator2@cargotrace.com')->first();
        $cust1 = User::where('email', 'customer1@cargotrace.com')->first();
        $cust2 = User::where('email', 'customer2@cargotrace.com')->first();
        $cust3 = User::where('email', 'customer3@cargotrace.com')->first();

        // Fetch Carriers
        $msk = Carrier::where('code', 'MSK')->first();
        $cma = Carrier::where('code', 'CMA')->first();
        $hapag = Carrier::where('code', 'HAPAG')->first();
        $one = Carrier::where('code', 'ONE')->first();
        $samudera = Carrier::where('code', 'SAMUDERA')->first();
        $sqCargo = Carrier::where('code', 'SQ-CARGO')->first();
        $lhCargo = Carrier::where('code', 'LH-CARGO')->first();

        // Fetch Locations
        $locJakarta = Location::where('code', 'IDTPP')->first();
        $locSurabaya = Location::where('code', 'IDSUB')->first();
        $locCgkAir = Location::where('code', 'IDCGK')->first();
        $locSingapore = Location::where('code', 'SGSIN')->first();
        $locSinAir = Location::where('code', 'SGSIN-AIR')->first();
        $locPortKlang = Location::where('code', 'MYPKG')->first();
        $locBangkok = Location::where('code', 'THLCH')->first();
        $locSaigon = Location::where('code', 'VNSGN')->first();
        $locColombo = Location::where('code', 'LKCMB')->first();
        $locSuez = Location::where('code', 'EGPSD')->first();
        $locRotterdam = Location::where('code', 'NLRTM')->first();
        $locHamburg = Location::where('code', 'DEHAM')->first();
        $locAntwerp = Location::where('code', 'BEANR')->first();
        $locFelixstowe = Location::where('code', 'GBFXT')->first();
        $locLeHavre = Location::where('code', 'FRLEH')->first();
        $locFraAir = Location::where('code', 'DEFRA')->first();
        $locRtmWh = Location::where('code', 'NLRTM-WH')->first();

        $now = Carbon::now();

        // =========================================================================
        // SHIPMENT 1: IN_TRANSIT, Delayed (HIGH), Exception: PORT_CONGESTION (Singapore -> Rotterdam)
        // =========================================================================
        $s1 = Shipment::create([
            'shipment_number' => 'CT-SEAEU-2026-0001',
            'customer_id' => $cust1->id,
            'carrier_id' => $msk->id,
            'origin_location_id' => $locSingapore->id,
            'destination_location_id' => $locRotterdam->id,
            'cargo_type' => 'Integrated Microchips & Semiconductor Wafers',
            'weight_kg' => 18500.00,
            'volume_cbm' => 68.50,
            'expected_departure' => $now->copy()->subDays(20),
            'expected_arrival' => $now->copy()->subDays(1),
            'estimated_arrival' => $now->copy()->addDays(2),
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => true,
            'delay_hours' => 72.00,
            'delay_severity' => Shipment::SEVERITY_HIGH,
            'delay_reason' => 'Extreme berth congestion & crane backlog at Port of Rotterdam Maasvlakte Terminal.',
        ]);

        ShipmentItem::create([
            'shipment_id' => $s1->id,
            'description' => '300mm Automotive Microcontroller Silicon Wafers',
            'quantity' => 120,
            'unit' => 'BOX',
            'weight_kg' => 8500.00,
        ]);
        ShipmentItem::create([
            'shipment_id' => $s1->id,
            'description' => 'Precision Power Management Integrated Circuits (PMIC)',
            'quantity' => 450,
            'unit' => 'CTN',
            'weight_kg' => 10000.00,
        ]);

        TrackingEvent::create([
            'shipment_id' => $s1->id,
            'status' => 'BOOKED',
            'event_time' => $now->copy()->subDays(22),
            'location_id' => $locSingapore->id,
            'location_name' => $locSingapore->name,
            'latitude' => $locSingapore->latitude,
            'longitude' => $locSingapore->longitude,
            'description' => 'Booking confirmed with carrier Maersk Line. Empty reefer containers assigned.',
            'is_exception' => false,
            'created_by' => $op1->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s1->id,
            'status' => 'PICKED_UP',
            'event_time' => $now->copy()->subDays(21),
            'location_id' => $locSingapore->id,
            'location_name' => 'Pasir Panjang Terminal Gate 4',
            'latitude' => $locSingapore->latitude,
            'longitude' => $locSingapore->longitude,
            'description' => 'Containers gated in and loaded onto vessel Maersk Mc-Kinney Moller.',
            'is_exception' => false,
            'created_by' => $op1->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s1->id,
            'status' => 'IN_TRANSIT',
            'event_time' => $now->copy()->subDays(20),
            'location_id' => $locSingapore->id,
            'location_name' => 'Strait of Malacca Checkpoint',
            'latitude' => 1.3500000,
            'longitude' => 103.7000000,
            'description' => 'Vessel departed Singapore port heading west toward Suez Canal.',
            'is_exception' => false,
            'created_by' => $op1->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s1->id,
            'status' => 'IN_TRANSIT',
            'event_time' => $now->copy()->subDays(8),
            'location_id' => $locSuez->id,
            'location_name' => $locSuez->name,
            'latitude' => $locSuez->latitude,
            'longitude' => $locSuez->longitude,
            'description' => 'Northbound convoy transit completed through Suez Canal safely.',
            'is_exception' => false,
            'created_by' => $op2->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s1->id,
            'status' => 'IN_TRANSIT',
            'event_time' => $now->copy()->subDays(1),
            'location_id' => $locRotterdam->id,
            'location_name' => 'North Sea Outer Anchorage Rotterdam',
            'latitude' => 52.0120000,
            'longitude' => 3.9800000,
            'description' => 'Vessel anchored outside Maasvlakte awaiting terminal berth slot allocation.',
            'is_exception' => true,
            'created_by' => $op2->id,
        ]);

        ShipmentException::create([
            'shipment_id' => $s1->id,
            'exception_type' => ShipmentException::TYPE_PORT_CONGESTION,
            'severity' => ShipmentException::SEVERITY_HIGH,
            'status' => ShipmentException::STATUS_OPEN,
            'description' => 'Vessel waiting at outer anchorage due to severe terminal berth congestion in Rotterdam Maasvlakte. Estimated berthing delay is 72 hours.',
            'detected_at' => $now->copy()->subDays(1),
            'resolved_at' => null,
            'resolved_by' => null,
        ]);

        Notification::create([
            'user_id' => $cust1->id,
            'shipment_id' => $s1->id,
            'title' => 'Severe Delay Alert: CT-SEAEU-2026-0001',
            'message' => 'Your shipment has encountered a 72-hour delay due to port congestion at Rotterdam. New ETA is ' . $now->copy()->addDays(2)->format('d M Y H:i') . '.',
            'is_read' => false,
        ]);

        AuditLog::create([
            'user_id' => $op2->id,
            'action' => 'EXCEPTION_RAISED',
            'entity_type' => 'App\Models\Shipment',
            'entity_id' => $s1->id,
            'old_values' => ['current_status' => 'IN_TRANSIT', 'is_delayed' => false, 'delay_hours' => 0.00],
            'new_values' => ['current_status' => 'IN_TRANSIT', 'is_delayed' => true, 'delay_hours' => 72.00, 'delay_severity' => 'HIGH'],
            'ip_address' => '195.169.128.45',
        ]);

        // =========================================================================
        // SHIPMENT 2: IN_TRANSIT, Delayed (MEDIUM), Exception: WEATHER_DELAY (Jakarta -> Hamburg)
        // =========================================================================
        $s2 = Shipment::create([
            'shipment_number' => 'CT-SEAEU-2026-0002',
            'customer_id' => $cust2->id,
            'carrier_id' => $hapag->id,
            'origin_location_id' => $locJakarta->id,
            'destination_location_id' => $locHamburg->id,
            'cargo_type' => 'Industrial Hydraulic Valves & Subsea Flanges',
            'weight_kg' => 24200.00,
            'volume_cbm' => 54.00,
            'expected_departure' => $now->copy()->subDays(14),
            'expected_arrival' => $now->copy()->addDays(6),
            'estimated_arrival' => $now->copy()->addDays(7),
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => true,
            'delay_hours' => 24.00,
            'delay_severity' => Shipment::SEVERITY_MEDIUM,
            'delay_reason' => 'Tropical cyclone diversion in southern Bay of Bengal forcing reduced cruising speed.',
        ]);

        ShipmentItem::create([
            'shipment_id' => $s2->id,
            'description' => 'High-Pressure Heavy Duty Hydraulic Valves',
            'quantity' => 80,
            'unit' => 'CRATE',
            'weight_kg' => 14200.00,
        ]);
        ShipmentItem::create([
            'shipment_id' => $s2->id,
            'description' => 'Subsea Industrial Flanges and Gaskets',
            'quantity' => 150,
            'unit' => 'PALLET',
            'weight_kg' => 10000.00,
        ]);

        TrackingEvent::create([
            'shipment_id' => $s2->id,
            'status' => 'PICKED_UP',
            'event_time' => $now->copy()->subDays(15),
            'location_id' => $locJakarta->id,
            'location_name' => $locJakarta->name,
            'latitude' => $locJakarta->latitude,
            'longitude' => $locJakarta->longitude,
            'description' => 'Container sealed and loaded onto MV Hamburg Express at Jakarta JICT.',
            'is_exception' => false,
            'created_by' => $op1->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s2->id,
            'status' => 'IN_TRANSIT',
            'event_time' => $now->copy()->subDays(14),
            'location_id' => $locJakarta->id,
            'location_name' => 'Sunda Strait Open Waters',
            'latitude' => -5.9200000,
            'longitude' => 105.8500000,
            'description' => 'Vessel exited Indonesian waters, crossing Indian Ocean routing.',
            'is_exception' => false,
            'created_by' => $op1->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s2->id,
            'status' => 'IN_TRANSIT',
            'event_time' => $now->copy()->subDays(4),
            'location_id' => $locColombo->id,
            'location_name' => 'South of Sri Lanka Maritime Corridor',
            'latitude' => 5.8000000,
            'longitude' => 80.5000000,
            'description' => 'Vessel navigating storm front; vessel master advised course diversion by 120 nautical miles.',
            'is_exception' => true,
            'created_by' => $op1->id,
        ]);

        ShipmentException::create([
            'shipment_id' => $s2->id,
            'exception_type' => ShipmentException::TYPE_WEATHER_DELAY,
            'severity' => ShipmentException::SEVERITY_MEDIUM,
            'status' => ShipmentException::STATUS_INVESTIGATING,
            'description' => 'Monsoon storm front forced ship speed reduction from 19 knots to 11 knots. ETA delayed by 24 hours.',
            'detected_at' => $now->copy()->subDays(4),
            'resolved_at' => null,
            'resolved_by' => null,
        ]);

        Notification::create([
            'user_id' => $cust2->id,
            'shipment_id' => $s2->id,
            'title' => 'Weather Advisory: CT-SEAEU-2026-0002',
            'message' => 'Tropical cyclone in the Indian Ocean has caused a 24-hour course diversion. Revised arrival in Hamburg.',
            'is_read' => true,
        ]);

        AuditLog::create([
            'user_id' => $op1->id,
            'action' => 'STATUS_UPDATE',
            'entity_type' => 'App\Models\Shipment',
            'entity_id' => $s2->id,
            'old_values' => ['estimated_arrival' => $now->copy()->addDays(6)->toDateTimeString()],
            'new_values' => ['estimated_arrival' => $now->copy()->addDays(7)->toDateTimeString(), 'delay_hours' => 24.00],
            'ip_address' => '103.28.14.88',
        ]);

        // =========================================================================
        // SHIPMENT 3: IN_TRANSIT, On-Time (Port Klang -> Antwerp)
        // =========================================================================
        $s3 = Shipment::create([
            'shipment_number' => 'CT-SEAEU-2026-0003',
            'customer_id' => $cust3->id,
            'carrier_id' => $cma->id,
            'origin_location_id' => $locPortKlang->id,
            'destination_location_id' => $locAntwerp->id,
            'cargo_type' => 'Consumer Smart Electronics & IoT Sensors',
            'weight_kg' => 14300.00,
            'volume_cbm' => 75.20,
            'expected_departure' => $now->copy()->subDays(10),
            'expected_arrival' => $now->copy()->addDays(12),
            'estimated_arrival' => $now->copy()->addDays(12),
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => false,
            'delay_hours' => 0.00,
            'delay_severity' => null,
            'delay_reason' => null,
        ]);

        ShipmentItem::create([
            'shipment_id' => $s3->id,
            'description' => 'Smart Ambient Lighting Controller Modules',
            'quantity' => 600,
            'unit' => 'CTN',
            'weight_kg' => 7200.00,
        ]);
        ShipmentItem::create([
            'shipment_id' => $s3->id,
            'description' => 'Wireless Mesh IoT Gateway Hubs',
            'quantity' => 400,
            'unit' => 'BOX',
            'weight_kg' => 7100.00,
        ]);

        TrackingEvent::create([
            'shipment_id' => $s3->id,
            'status' => 'PICKED_UP',
            'event_time' => $now->copy()->subDays(11),
            'location_id' => $locPortKlang->id,
            'location_name' => $locPortKlang->name,
            'latitude' => $locPortKlang->latitude,
            'longitude' => $locPortKlang->longitude,
            'description' => 'Container loaded at Northport Terminal berth 12.',
            'is_exception' => false,
            'created_by' => $op1->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s3->id,
            'status' => 'IN_TRANSIT',
            'event_time' => $now->copy()->subDays(10),
            'location_id' => $locPortKlang->id,
            'location_name' => 'Strait of Malacca North Approach',
            'latitude' => 3.2000000,
            'longitude' => 101.1000000,
            'description' => 'CMA CGM Antoine de Saint Exupery underway on schedule.',
            'is_exception' => false,
            'created_by' => $op1->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s3->id,
            'status' => 'IN_TRANSIT',
            'event_time' => $now->copy()->subDays(5),
            'location_id' => $locColombo->id,
            'location_name' => $locColombo->name,
            'latitude' => $locColombo->latitude,
            'longitude' => $locColombo->longitude,
            'description' => 'Transshipment bunker call at Port of Colombo completed without disruption.',
            'is_exception' => false,
            'created_by' => $op1->id,
        ]);

        Notification::create([
            'user_id' => $cust3->id,
            'shipment_id' => $s3->id,
            'title' => 'Transit Update: CT-SEAEU-2026-0003',
            'message' => 'Your shipment has successfully bunkered at Colombo and is cruising on schedule toward Antwerp.',
            'is_read' => true,
        ]);

        // =========================================================================
        // SHIPMENT 4: DELIVERED, On-Time Air Cargo (Jakarta -> Frankfurt)
        // =========================================================================
        $s4 = Shipment::create([
            'shipment_number' => 'CT-SEAEU-2026-0004',
            'customer_id' => $cust1->id,
            'carrier_id' => $lhCargo->id,
            'origin_location_id' => $locCgkAir->id,
            'destination_location_id' => $locFraAir->id,
            'cargo_type' => 'Avionics Flight Instrumentation & Sensors (Air Cargo)',
            'weight_kg' => 1250.00,
            'volume_cbm' => 6.80,
            'expected_departure' => $now->copy()->subDays(4),
            'expected_arrival' => $now->copy()->subDays(2),
            'estimated_arrival' => $now->copy()->subDays(2),
            'current_status' => Shipment::STATUS_DELIVERED,
            'is_delayed' => false,
            'delay_hours' => 0.00,
            'delay_severity' => null,
            'delay_reason' => null,
        ]);

        ShipmentItem::create([
            'shipment_id' => $s4->id,
            'description' => 'Laser Gyroscope Flight Calibration Units',
            'quantity' => 12,
            'unit' => 'CASE',
            'weight_kg' => 1250.00,
        ]);

        TrackingEvent::create([
            'shipment_id' => $s4->id,
            'status' => 'PICKED_UP',
            'event_time' => $now->copy()->subDays(4)->setTime(8, 0),
            'location_id' => $locCgkAir->id,
            'location_name' => 'Soekarno-Hatta International Cargo Terminal Area',
            'latitude' => $locCgkAir->latitude,
            'longitude' => $locCgkAir->longitude,
            'description' => 'Air cargo accepted, X-ray screened, and built onto ULD pallet.',
            'is_exception' => false,
            'created_by' => $op1->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s4->id,
            'status' => 'IN_TRANSIT',
            'event_time' => $now->copy()->subDays(4)->setTime(13, 30),
            'location_id' => $locCgkAir->id,
            'location_name' => 'CGK Runway Departure',
            'latitude' => $locCgkAir->latitude,
            'longitude' => $locCgkAir->longitude,
            'description' => 'Flight LH8433 airborne bound for Frankfurt Main Airport.',
            'is_exception' => false,
            'created_by' => $op1->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s4->id,
            'status' => 'IN_TRANSIT',
            'event_time' => $now->copy()->subDays(3)->setTime(6, 45),
            'location_id' => $locFraAir->id,
            'location_name' => 'Frankfurt CargoCity South Ramp',
            'latitude' => $locFraAir->latitude,
            'longitude' => $locFraAir->longitude,
            'description' => 'Aircraft landed, ULD broken down and transferred to customs inspection warehouse.',
            'is_exception' => false,
            'created_by' => $op2->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s4->id,
            'status' => 'DELIVERED',
            'event_time' => $now->copy()->subDays(2)->setTime(14, 15),
            'location_id' => $locFraAir->id,
            'location_name' => 'Frankfurt Freight Forwarder Dock 7',
            'latitude' => $locFraAir->latitude,
            'longitude' => $locFraAir->longitude,
            'description' => 'Customs import released and cargo signed for by authorized consignee agent.',
            'is_exception' => false,
            'created_by' => $op2->id,
        ]);

        Notification::create([
            'user_id' => $cust1->id,
            'shipment_id' => $s4->id,
            'title' => 'Shipment Delivered: CT-SEAEU-2026-0004',
            'message' => 'Your air cargo consignment has been successfully delivered and signed for at Frankfurt CargoCity.',
            'is_read' => true,
        ]);

        AuditLog::create([
            'user_id' => $op2->id,
            'action' => 'STATUS_CHANGE',
            'entity_type' => 'App\Models\Shipment',
            'entity_id' => $s4->id,
            'old_values' => ['current_status' => 'IN_TRANSIT'],
            'new_values' => ['current_status' => 'DELIVERED'],
            'ip_address' => '82.165.197.1',
        ]);

        // =========================================================================
        // SHIPMENT 5: DELIVERED, Resolved Exception (Bangkok -> Le Havre)
        // =========================================================================
        $s5 = Shipment::create([
            'shipment_number' => 'CT-SEAEU-2026-0005',
            'customer_id' => $cust3->id,
            'carrier_id' => $one->id,
            'origin_location_id' => $locBangkok->id,
            'destination_location_id' => $locLeHavre->id,
            'cargo_type' => 'Commercial Automotive Radial Tires & Polymer Seals',
            'weight_kg' => 21800.00,
            'volume_cbm' => 62.00,
            'expected_departure' => $now->copy()->subDays(28),
            'expected_arrival' => $now->copy()->subDays(5),
            'estimated_arrival' => $now->copy()->subDays(4),
            'current_status' => Shipment::STATUS_DELIVERED,
            'is_delayed' => true,
            'delay_hours' => 6.00,
            'delay_severity' => Shipment::SEVERITY_LOW,
            'delay_reason' => 'Documentation amendment on Certificate of Origin verified at Port Said.',
        ]);

        ShipmentItem::create([
            'shipment_id' => $s5->id,
            'description' => 'Heavy Commercial Vehicle Tubeless Radial Tires',
            'quantity' => 320,
            'unit' => 'PCS',
            'weight_kg' => 15800.00,
        ]);
        ShipmentItem::create([
            'shipment_id' => $s5->id,
            'description' => 'Industrial Vulcanized Polymer Sealing Rings',
            'quantity' => 120,
            'unit' => 'BOX',
            'weight_kg' => 6000.00,
        ]);

        TrackingEvent::create([
            'shipment_id' => $s5->id,
            'status' => 'PICKED_UP',
            'event_time' => $now->copy()->subDays(29),
            'location_id' => $locBangkok->id,
            'location_name' => $locBangkok->name,
            'latitude' => $locBangkok->latitude,
            'longitude' => $locBangkok->longitude,
            'description' => 'Containers loaded at Laem Chabang Terminal C3.',
            'is_exception' => false,
            'created_by' => $op1->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s5->id,
            'status' => 'IN_TRANSIT',
            'event_time' => $now->copy()->subDays(14),
            'location_id' => $locSuez->id,
            'location_name' => $locSuez->name,
            'latitude' => $locSuez->latitude,
            'longitude' => $locSuez->longitude,
            'description' => 'Suez maritime authority flagged Certificate of Origin HS code typo.',
            'is_exception' => true,
            'created_by' => $op1->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s5->id,
            'status' => 'IN_TRANSIT',
            'event_time' => $now->copy()->subDays(13),
            'location_id' => $locSuez->id,
            'location_name' => $locSuez->name,
            'latitude' => $locSuez->latitude,
            'longitude' => $locSuez->longitude,
            'description' => 'Amended documentation submitted by shipper and validated. Clearance issued.',
            'is_exception' => false,
            'created_by' => $op1->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s5->id,
            'status' => 'DELIVERED',
            'event_time' => $now->copy()->subDays(4),
            'location_id' => $locLeHavre->id,
            'location_name' => $locLeHavre->name,
            'latitude' => $locLeHavre->latitude,
            'longitude' => $locLeHavre->longitude,
            'description' => 'Discharged at Terminal de France and collected by European carrier.',
            'is_exception' => false,
            'created_by' => $op2->id,
        ]);

        ShipmentException::create([
            'shipment_id' => $s5->id,
            'exception_type' => ShipmentException::TYPE_DOCUMENTATION_ISSUE,
            'severity' => ShipmentException::SEVERITY_LOW,
            'status' => ShipmentException::STATUS_RESOLVED,
            'description' => 'HS tariff code typo between commercial invoice and export manifest held transit approval.',
            'detected_at' => $now->copy()->subDays(14),
            'resolved_at' => $now->copy()->subDays(13),
            'resolved_by' => $op1->id,
        ]);

        Notification::create([
            'user_id' => $cust3->id,
            'shipment_id' => $s5->id,
            'title' => 'Issue Resolved: CT-SEAEU-2026-0005',
            'message' => 'The documentation discrepancy was successfully resolved and the cargo was delivered at Le Havre.',
            'is_read' => true,
        ]);

        AuditLog::create([
            'user_id' => $op1->id,
            'action' => 'EXCEPTION_RESOLVED',
            'entity_type' => 'App\Models\ShipmentException',
            'entity_id' => $s5->id,
            'old_values' => ['status' => 'OPEN'],
            'new_values' => ['status' => 'RESOLVED', 'resolved_by' => $op1->id],
            'ip_address' => '103.28.14.88',
        ]);

        // =========================================================================
        // SHIPMENT 6: PICKED_UP (Surabaya -> Felixstowe)
        // =========================================================================
        $s6 = Shipment::create([
            'shipment_number' => 'CT-SEAEU-2026-0006',
            'customer_id' => $cust2->id,
            'carrier_id' => $msk->id,
            'origin_location_id' => $locSurabaya->id,
            'destination_location_id' => $locFelixstowe->id,
            'cargo_type' => 'Textile Finished Garments & Organic Yarns',
            'weight_kg' => 19400.00,
            'volume_cbm' => 78.00,
            'expected_departure' => $now->copy()->addDay(),
            'expected_arrival' => $now->copy()->addDays(24),
            'estimated_arrival' => $now->copy()->addDays(24),
            'current_status' => Shipment::STATUS_PICKED_UP,
            'is_delayed' => false,
            'delay_hours' => 0.00,
            'delay_severity' => null,
            'delay_reason' => null,
        ]);

        ShipmentItem::create([
            'shipment_id' => $s6->id,
            'description' => 'Organic Cotton Yarn Spools',
            'quantity' => 500,
            'unit' => 'CARTON',
            'weight_kg' => 11000.00,
        ]);
        ShipmentItem::create([
            'shipment_id' => $s6->id,
            'description' => 'Woven Apparel Garment Packs',
            'quantity' => 380,
            'unit' => 'BOX',
            'weight_kg' => 8400.00,
        ]);

        TrackingEvent::create([
            'shipment_id' => $s6->id,
            'status' => 'PICKED_UP',
            'event_time' => $now->copy()->subHours(6),
            'location_id' => $locSurabaya->id,
            'location_name' => $locSurabaya->name,
            'latitude' => $locSurabaya->latitude,
            'longitude' => $locSurabaya->longitude,
            'description' => 'Container stuffed at manufacturer facility and received at Tanjung Perak CY block B4.',
            'is_exception' => false,
            'created_by' => $op1->id,
        ]);

        // =========================================================================
        // SHIPMENT 7: BOOKED (Ho Chi Minh City -> Rotterdam)
        // =========================================================================
        $s7 = Shipment::create([
            'shipment_number' => 'CT-SEAEU-2026-0007',
            'customer_id' => $cust3->id,
            'carrier_id' => $cma->id,
            'origin_location_id' => $locSaigon->id,
            'destination_location_id' => $locRotterdam->id,
            'cargo_type' => 'Footwear & High-Performance Athletic Equipment',
            'weight_kg' => 16200.00,
            'volume_cbm' => 65.00,
            'expected_departure' => $now->copy()->addDays(3),
            'expected_arrival' => $now->copy()->addDays(27),
            'estimated_arrival' => $now->copy()->addDays(27),
            'current_status' => Shipment::STATUS_BOOKED,
            'is_delayed' => false,
            'delay_hours' => 0.00,
            'delay_severity' => null,
            'delay_reason' => null,
        ]);

        ShipmentItem::create([
            'shipment_id' => $s7->id,
            'description' => 'Athletic Trail Running Shoes',
            'quantity' => 850,
            'unit' => 'CARTON',
            'weight_kg' => 9200.00,
        ]);
        ShipmentItem::create([
            'shipment_id' => $s7->id,
            'description' => 'Ergonomic Technical Backpacks',
            'quantity' => 450,
            'unit' => 'BOX',
            'weight_kg' => 7000.00,
        ]);

        TrackingEvent::create([
            'shipment_id' => $s7->id,
            'status' => 'BOOKED',
            'event_time' => $now->copy()->subDay(),
            'location_id' => $locSaigon->id,
            'location_name' => $locSaigon->name,
            'latitude' => $locSaigon->latitude,
            'longitude' => $locSaigon->longitude,
            'description' => 'Carrier booking slot confirmed on CMA CGM Jacques Saade. Empty container released for packing.',
            'is_exception' => false,
            'created_by' => $op1->id,
        ]);

        // =========================================================================
        // SHIPMENT 8: CREATED (Draft stage) (Singapore -> Hamburg)
        // =========================================================================
        $s8 = Shipment::create([
            'shipment_number' => 'CT-SEAEU-2026-0008',
            'customer_id' => $cust2->id,
            'carrier_id' => $hapag->id,
            'origin_location_id' => $locSingapore->id,
            'destination_location_id' => $locHamburg->id,
            'cargo_type' => 'Solar Photovoltaic Inverters & Storage Cells',
            'weight_kg' => 22000.00,
            'volume_cbm' => 70.00,
            'expected_departure' => $now->copy()->addDays(5),
            'expected_arrival' => $now->copy()->addDays(29),
            'estimated_arrival' => $now->copy()->addDays(29),
            'current_status' => Shipment::STATUS_CREATED,
            'is_delayed' => false,
            'delay_hours' => 0.00,
            'delay_severity' => null,
            'delay_reason' => null,
        ]);

        ShipmentItem::create([
            'shipment_id' => $s8->id,
            'description' => 'Commercial 3-Phase Solar Grid Inverters',
            'quantity' => 140,
            'unit' => 'CRATE',
            'weight_kg' => 22000.00,
        ]);

        TrackingEvent::create([
            'shipment_id' => $s8->id,
            'status' => 'CREATED',
            'event_time' => $now->copy()->subHours(2),
            'location_id' => $locSingapore->id,
            'location_name' => $locSingapore->name,
            'latitude' => $locSingapore->latitude,
            'longitude' => $locSingapore->longitude,
            'description' => 'Work order initiated in CargoTrace platform. Documentation verification pending.',
            'is_exception' => false,
            'created_by' => $cust2->id,
        ]);

        // =========================================================================
        // SHIPMENT 9: CANCELLED (Jakarta -> Rotterdam)
        // =========================================================================
        $s9 = Shipment::create([
            'shipment_number' => 'CT-SEAEU-2026-0009',
            'customer_id' => $cust1->id,
            'carrier_id' => $samudera->id,
            'origin_location_id' => $locJakarta->id,
            'destination_location_id' => $locRotterdam->id,
            'cargo_type' => 'Specialty Arabica Coffee Beans (Grade 1)',
            'weight_kg' => 19800.00,
            'volume_cbm' => 60.00,
            'expected_departure' => $now->copy()->subDays(6),
            'expected_arrival' => $now->copy()->addDays(18),
            'estimated_arrival' => null,
            'current_status' => Shipment::STATUS_CANCELLED,
            'is_delayed' => false,
            'delay_hours' => 0.00,
            'delay_severity' => null,
            'delay_reason' => 'Export booking order cancelled by customer due to buyer letter of credit expiration.',
        ]);

        ShipmentItem::create([
            'shipment_id' => $s9->id,
            'description' => 'Sumatra Mandheling Arabica Green Coffee Beans',
            'quantity' => 330,
            'unit' => 'BAG',
            'weight_kg' => 19800.00,
        ]);

        TrackingEvent::create([
            'shipment_id' => $s9->id,
            'status' => 'CREATED',
            'event_time' => $now->copy()->subDays(7),
            'location_id' => $locJakarta->id,
            'location_name' => $locJakarta->name,
            'latitude' => $locJakarta->latitude,
            'longitude' => $locJakarta->longitude,
            'description' => 'Draft order created by customer.',
            'is_exception' => false,
            'created_by' => $cust1->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s9->id,
            'status' => 'CANCELLED',
            'event_time' => $now->copy()->subDays(5),
            'location_id' => $locJakarta->id,
            'location_name' => $locJakarta->name,
            'latitude' => $locJakarta->latitude,
            'longitude' => $locJakarta->longitude,
            'description' => 'Shipment cancelled by shipper before container pickup. Booking ref revoked.',
            'is_exception' => false,
            'created_by' => $admin->id,
        ]);

        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'ORDER_CANCELLED',
            'entity_type' => 'App\Models\Shipment',
            'entity_id' => $s9->id,
            'old_values' => ['current_status' => 'CREATED'],
            'new_values' => ['current_status' => 'CANCELLED', 'delay_reason' => 'Letter of credit expired'],
            'ip_address' => '127.0.0.1',
        ]);

        // =========================================================================
        // SHIPMENT 10: IN_TRANSIT, Delayed (HIGH), Exception: CUSTOMS_HOLD (Air Cargo Singapore -> Frankfurt)
        // =========================================================================
        $s10 = Shipment::create([
            'shipment_number' => 'CT-SEAEU-2026-0010',
            'customer_id' => $cust1->id,
            'carrier_id' => $sqCargo->id,
            'origin_location_id' => $locSinAir->id,
            'destination_location_id' => $locFraAir->id,
            'cargo_type' => 'Industrial Lithium Energy Storage Modules (UN3480 Dangerous Goods)',
            'weight_kg' => 3400.00,
            'volume_cbm' => 14.20,
            'expected_departure' => $now->copy()->subDays(3),
            'expected_arrival' => $now->copy()->subDay(),
            'estimated_arrival' => $now->copy()->addDay(),
            'current_status' => Shipment::STATUS_IN_TRANSIT,
            'is_delayed' => true,
            'delay_hours' => 48.00,
            'delay_severity' => Shipment::SEVERITY_HIGH,
            'delay_reason' => 'German Federal Aviation / Customs physical audit for UN38.3 test report certification.',
        ]);

        ShipmentItem::create([
            'shipment_id' => $s10->id,
            'description' => 'Lithium Iron Phosphate (LiFePO4) 48V Storage Modules',
            'quantity' => 48,
            'unit' => 'CRATE',
            'weight_kg' => 3400.00,
        ]);

        TrackingEvent::create([
            'shipment_id' => $s10->id,
            'status' => 'PICKED_UP',
            'event_time' => $now->copy()->subDays(3)->setTime(10, 0),
            'location_id' => $locSinAir->id,
            'location_name' => $locSinAir->name,
            'latitude' => $locSinAir->latitude,
            'longitude' => $locSinAir->longitude,
            'description' => 'Dangerous goods checked, DG declaration verified, loaded onto SQ7388 freighter.',
            'is_exception' => false,
            'created_by' => $op1->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s10->id,
            'status' => 'IN_TRANSIT',
            'event_time' => $now->copy()->subDays(3)->setTime(14, 0),
            'location_id' => $locSinAir->id,
            'location_name' => 'Changi International Airspace',
            'latitude' => $locSinAir->latitude,
            'longitude' => $locSinAir->longitude,
            'description' => 'Freighter departed Singapore Changi nonstop to Frankfurt.',
            'is_exception' => false,
            'created_by' => $op1->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s10->id,
            'status' => 'IN_TRANSIT',
            'event_time' => $now->copy()->subDays(2)->setTime(5, 30),
            'location_id' => $locFraAir->id,
            'location_name' => $locFraAir->name,
            'latitude' => $locFraAir->latitude,
            'longitude' => $locFraAir->longitude,
            'description' => 'Aircraft landed safely at Frankfurt CargoCity; transferred to handling shed.',
            'is_exception' => false,
            'created_by' => $op2->id,
        ]);
        TrackingEvent::create([
            'shipment_id' => $s10->id,
            'status' => 'IN_TRANSIT',
            'event_time' => $now->copy()->subDay(),
            'location_id' => $locFraAir->id,
            'location_name' => 'Frankfurt Zollamt Customs Security Zone',
            'latitude' => $locFraAir->latitude,
            'longitude' => $locFraAir->longitude,
            'description' => 'German Customs issued physical inspection hold pending technical documentation validation.',
            'is_exception' => true,
            'created_by' => $op2->id,
        ]);

        ShipmentException::create([
            'shipment_id' => $s10->id,
            'exception_type' => ShipmentException::TYPE_CUSTOMS_HOLD,
            'severity' => ShipmentException::SEVERITY_HIGH,
            'status' => ShipmentException::STATUS_OPEN,
            'description' => 'Zollamt Frankfurt issued customs hold on lithium dangerous goods cargo for mandatory UN38.3 test summary cross-examination.',
            'detected_at' => $now->copy()->subDay(),
            'resolved_at' => null,
            'resolved_by' => null,
        ]);

        Notification::create([
            'user_id' => $cust1->id,
            'shipment_id' => $s10->id,
            'title' => 'Critical: Customs Inspection Hold CT-SEAEU-2026-0010',
            'message' => 'Customs hold placed at Frankfurt Airport for dangerous goods paperwork review. Expected release within 48h.',
            'is_read' => false,
        ]);

        AuditLog::create([
            'user_id' => $op2->id,
            'action' => 'CUSTOMS_HOLD_REGISTERED',
            'entity_type' => 'App\Models\Shipment',
            'entity_id' => $s10->id,
            'old_values' => ['is_delayed' => false, 'delay_hours' => 0.00],
            'new_values' => ['is_delayed' => true, 'delay_hours' => 48.00, 'delay_severity' => 'HIGH'],
            'ip_address' => '82.165.197.1',
        ]);
    }
}
