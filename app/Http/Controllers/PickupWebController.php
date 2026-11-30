<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\User;
use App\Models\Notification;
use App\Models\TrackingEvent;
use App\Services\AuditService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PickupWebController extends Controller
{
    /**
     * Show form for Customer to request package pickup / delivery.
     */
    public function create(): View|RedirectResponse
    {
        $user = Auth::user();

        // Operator & Admin bertugas menyetujui dan memproses antrean jemput, bukan membuat request jemput
        if ($user && !$user->isCustomer()) {
            return redirect()->route('operator.queue')
                ->with('info', 'Form Antar Barang hanya diperuntukkan bagi customer. Silakan kelola antrean jemput paket.');
        }
        $defaultCity = 'Jakarta';

        // Only allow domestic (Indonesia) and the 10 specified international countries:
        // Malaysia, Filipina, Singapura, Thailand, Brunei Darussalam, Vietnam, Laos, Myanmar, Kamboja, Timor Leste
        $allowedCountries = [
            'Indonesia',
            'Malaysia',
            'Philippines',
            'Singapore',
            'Thailand',
            'Brunei Darussalam',
            'Vietnam',
            'Laos',
            'Myanmar',
            'Cambodia',
            'Timor Leste',
        ];

        $locations = Location::whereIn('country', $allowedCountries)
            ->orderBy('country')
            ->orderBy('city')
            ->get();

        return view('pickup.create', compact('user', 'defaultCity', 'locations'));
    }

    /**
     * Store new pickup shipment with calculated distance pricing (Rp 1.500 / km).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sender_name' => 'required|string|max:255',
            'sender_email' => 'required|email|max:255',
            'sender_city' => 'required|string|max:255',
            'cargo_type' => 'required|string|max:255',
            'item_quantity' => 'required|integer|min:1',
            'weight_kg' => 'required|numeric|min:0.1',
            'distance_km' => 'nullable|numeric|min:0.1',
            'is_international' => 'required|boolean',
            'destination_location_id' => 'nullable|exists:locations,id',
            'receiver_name' => 'nullable|string|max:255',
            'destination_address' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();

        // Operator & Admin bertugas menyetujui dan memproses antrean jemput, bukan membuat request jemput
        if ($user && !$user->isCustomer()) {
            return redirect()->route('operator.queue')
                ->with('error', 'Hanya customer yang dapat mendaftarkan penjemputan paket.');
        }
        $ratePerKm = 1500.00;
        $distanceKm = !empty($validated['distance_km']) ? (float) $validated['distance_km'] : 12.0;
        $phase1Cost = round($distanceKm * $ratePerKm, 2);
        $isInternational = (bool) $validated['is_international'];

        // Determine origin & destination locations
        $originLocation = Location::where('city', 'like', "%{$validated['sender_city']}%")->first()
            ?? Location::where('country', 'Indonesia')->first()
            ?? Location::first();

        if (!empty($validated['destination_location_id'])) {
            $destLocation = Location::findOrFail($validated['destination_location_id']);
        } else {
            $destLocation = $isInternational
                ? (Location::where('code', 'SGSIN')->first() ?? Location::where('country', 'Singapore')->first() ?? Location::where('country', '!=', 'Indonesia')->first() ?? $originLocation)
                : (Location::where('country', 'Indonesia')->where('id', '!=', $originLocation->id)->first() ?? $originLocation);
        }

        $defaultCarrier = Carrier::where('is_active', true)->first();

        // Detect closest seaport hub based on sender city across all Indonesian regions
        $cityLower = strtolower($validated['sender_city']);
        if (str_contains($cityLower, 'surabaya') || str_contains($cityLower, 'sidoarjo') || str_contains($cityLower, 'malang') || str_contains($cityLower, 'gresik') || str_contains($cityLower, 'timur') || str_contains($cityLower, 'bali') || str_contains($cityLower, 'denpasar') || str_contains($cityLower, 'mataram') || str_contains($cityLower, 'kupang') || str_contains($cityLower, 'ntb') || str_contains($cityLower, 'ntt') || str_contains($cityLower, 'kediri') || str_contains($cityLower, 'jember') || str_contains($cityLower, 'banyuwangi') || str_contains($cityLower, 'probolinggo') || str_contains($cityLower, 'pasuruan') || str_contains($cityLower, 'madiun') || str_contains($cityLower, 'blitar') || str_contains($cityLower, 'batu') || str_contains($cityLower, 'madura')) {
            $closestPortName = 'Port of Tanjung Perak (Surabaya, IDSUB)';
        } elseif (str_contains($cityLower, 'singapore') || str_contains($cityLower, 'singapura') || str_contains($cityLower, 'batam') || str_contains($cityLower, 'bintan') || str_contains($cityLower, 'tanjungpinang') || str_contains($cityLower, 'kepulauan riau') || str_contains($cityLower, 'kep. riau')) {
            $closestPortName = 'Port of Singapore (Pasir Panjang Terminal, SGSIN)';
        } elseif (str_contains($cityLower, 'semarang') || str_contains($cityLower, 'solo') || str_contains($cityLower, 'surakarta') || str_contains($cityLower, 'jogja') || str_contains($cityLower, 'yogyakarta') || str_contains($cityLower, 'tengah') || str_contains($cityLower, 'tegal') || str_contains($cityLower, 'pekalongan') || str_contains($cityLower, 'cilacap') || str_contains($cityLower, 'kudus') || str_contains($cityLower, 'magelang') || str_contains($cityLower, 'salatiga') || str_contains($cityLower, 'purwokerto') || str_contains($cityLower, 'banyumas')) {
            $closestPortName = 'Port of Tanjung Emas (Semarang, IDSRG)';
        } elseif (str_contains($cityLower, 'medan') || str_contains($cityLower, 'belawan') || str_contains($cityLower, 'sumatera') || str_contains($cityLower, 'aceh') || str_contains($cityLower, 'padang') || str_contains($cityLower, 'pekanbaru') || str_contains($cityLower, 'dumai') || str_contains($cityLower, 'palembang') || str_contains($cityLower, 'jambi') || str_contains($cityLower, 'lampung') || str_contains($cityLower, 'bengkulu') || str_contains($cityLower, 'bangka') || str_contains($cityLower, 'belitung')) {
            $closestPortName = 'Port of Belawan (Medan, IDBLW)';
        } else {
            $closestPortName = 'Port of Tanjung Priok (Jakarta, IDTPP)';
        }

        // Calculate dynamic Phase 2 maritime shipping cost based on origin port, destination port & weight
        $phase2Cost = $isInternational
            ? self::calculateMaritimePhase2Cost($closestPortName, $destLocation, (float) $validated['weight_kg'])
            : 0.00;

        $prefix = config('cargotrace.shipment_prefix', 'CT-SEAEU-');
        $shipmentNumber = $prefix . date('Y') . '-' . strtoupper(Str::random(5));

        $shipment = DB::transaction(function () use (
            $validated,
            $user,
            $shipmentNumber,
            $originLocation,
            $destLocation,
            $defaultCarrier,
            $closestPortName,
            $distanceKm,
            $ratePerKm,
            $phase1Cost,
            $isInternational,
            $phase2Cost,
            $request
        ) {
            $s = Shipment::create([
                'shipment_number' => $shipmentNumber,
                'customer_id' => $user->id,
                'sender_name' => $validated['sender_name'],
                'sender_email' => $validated['sender_email'],
                'sender_city' => $validated['sender_city'],
                'closest_port_name' => $closestPortName,
                'carrier_id' => $defaultCarrier ? $defaultCarrier->id : 1,
                'origin_location_id' => $originLocation->id,
                'destination_location_id' => $destLocation->id,
                'receiver_name' => $validated['receiver_name'] ?? null,
                'destination_address' => $validated['destination_address'] ?? null,
                'cargo_type' => $validated['cargo_type'],
                'item_quantity' => $validated['item_quantity'],
                'weight_kg' => $validated['weight_kg'],
                'volume_cbm' => max(0.05, round($validated['weight_kg'] * 0.003, 3)),
                'distance_km' => $distanceKm,
                'rate_per_km' => $ratePerKm,
                'phase1_cost' => $phase1Cost,
                'phase1_paid' => false,
                'phase1_paid_at' => null,
                'is_international' => $isInternational,
                'phase2_cost' => $phase2Cost,
                'phase2_paid' => false,
                'phase2_paid_at' => null,
                'pickup_status' => Shipment::PICKUP_WAITING_PAYMENT,
                'current_status' => Shipment::STATUS_CREATED,
                'expected_departure' => Carbon::now()->addDays(1),
                'expected_arrival' => Carbon::now()->addDays($isInternational ? 14 : 3),
                'estimated_arrival' => Carbon::now()->addDays($isInternational ? 14 : 3),
                'is_delayed' => false,
                'delay_hours' => 0.00,
            ]);

            // Create initial item
            $s->items()->create([
                'description' => $validated['cargo_type'] . ' (' . $validated['item_quantity'] . ' unit)',
                'quantity' => $validated['item_quantity'],
                'unit' => 'PKG',
                'weight_kg' => $validated['weight_kg'],
            ]);

            // Initial Tracking Event
            $s->trackingEvents()->create([
                'location_id' => $originLocation->id,
                'event_time' => Carbon::now(),
                'status' => Shipment::STATUS_CREATED,
                'location_name' => $validated['sender_city'] . ', ' . $originLocation->country,
                'latitude' => $originLocation->latitude,
                'longitude' => $originLocation->longitude,
                'description' => "Permintaan penjemputan barang kargo didaftarkan oleh {$validated['sender_name']}. Menunggu pembayaran penjemputan (Fase 1).",
                'created_by' => $user->id,
            ]);

            // Audit Log
            AuditService::log(
                action: 'CREATE',
                entityType: Shipment::class,
                entityId: $s->id,
                oldValues: null,
                newValues: $s->toArray(),
                userId: $user->id,
                ipAddress: $request->ip()
            );

            return $s;
        });

        return redirect()->route('pickup.payment', $shipment->id)
            ->with('success', __('cargo.pickup_created_success'));
    }

    /**
     * Show payment breakdown and checkout for Phase 1 & Phase 2.
     */
    public function payment(int $id): View|RedirectResponse
    {
        $user = Auth::user();
        $shipment = Shipment::with(['originLocation', 'destinationLocation', 'carrier'])->findOrFail($id);

        if ($user->isCustomer() && (int) $shipment->customer_id !== (int) $user->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        return view('pickup.payment', compact('shipment'));
    }

    /**
     * Customer pays Phase 1 (Distance Pickup Fee @ Rp 1.500/km).
     */
    public function payPhase1(Request $request, int $id): RedirectResponse
    {
        $user = Auth::user();
        $shipment = Shipment::findOrFail($id);

        if (!$user || !$user->isCustomer() || (int) $shipment->customer_id !== (int) $user->id) {
            abort(403, 'Hanya pelanggan pemilik paket yang dapat melakukan pembayaran.');
        }

        if ($shipment->phase1_paid) {
            return redirect()->route('pickup.payment', $shipment->id)
                ->with('info', __('cargo.phase1_already_paid'));
        }

        DB::transaction(function () use ($shipment, $user, $request) {
            $oldValues = $shipment->toArray();

            $shipment->update([
                'phase1_paid' => true,
                'phase1_paid_at' => Carbon::now(),
                'pickup_status' => Shipment::PICKUP_PAID_WAITING_DISPATCH,
            ]);

            // Record tracking event
            $shipment->trackingEvents()->create([
                'location_id' => $shipment->origin_location_id,
                'event_time' => Carbon::now(),
                'status' => Shipment::STATUS_CREATED,
                'location_name' => $shipment->sender_city . ' (Lokasi Penjemputan)',
                'latitude' => $shipment->originLocation->latitude ?? -6.2,
                'longitude' => $shipment->originLocation->longitude ?? 106.8,
                'description' => "Pembayaran biaya penjemputan sebesar Rp " . number_format($shipment->phase1_cost, 0, ',', '.') . " LUNAS. Menunggu armada penjemput diberangkatkan oleh operator menuju pelabuhan terdekat: " . ($shipment->closest_port_name ?? 'Pelabuhan Terdekat') . ".",
                'created_by' => $user->id,
            ]);

            // Notify Customer
            Notification::create([
                'user_id' => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title' => 'Pembayaran Penjemputan LUNAS (Resi: ' . $shipment->shipment_number . ')',
                'message' => "Biaya penjemputan Rp " . number_format($shipment->phase1_cost, 0, ',', '.') . " telah diterima. Operator kami sedang menyiapkan mobil kurir penjemput ke lokasi Anda untuk diantar ke " . ($shipment->closest_port_name ?? 'pelabuhan transit') . ".",
                'is_read' => false,
            ]);

            // Notify all Admins & Operators
            $staffUsers = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_OPERATOR])->get();
            foreach ($staffUsers as $staff) {
                Notification::create([
                    'user_id' => $staff->id,
                    'shipment_id' => $shipment->id,
                    'title' => '📦 Pesanan Siap Jemput: ' . $shipment->shipment_number,
                    'message' => "Pelanggan {$shipment->sender_name} telah melunasi penjemputan di {$shipment->sender_city} (Jarak: {$shipment->distance_km} km). Rute pelabuhan terdekat: " . ($shipment->closest_port_name ?? 'Pelabuhan Terdekat') . ". Silakan gerakkan mobil penjemput.",
                    'is_read' => false,
                ]);
            }

            AuditService::log(
                action: 'PAYMENT_PHASE1',
                entityType: Shipment::class,
                entityId: $shipment->id,
                oldValues: $oldValues,
                newValues: $shipment->fresh()->toArray(),
                userId: $user->id,
                ipAddress: $request->ip()
            );
        });

        return redirect()->route('pickup.payment', $shipment->id)
            ->with('success', __('cargo.phase1_payment_success'));
    }

    /**
     * Operator / Admin dispatches the courier van to pick up cargo.
     */
    public function dispatchCourier(Request $request, int $id): RedirectResponse
    {
        $user = Auth::user();
        $shipment = Shipment::findOrFail($id);

        if (!$shipment->phase1_paid) {
            return back()->with('error', 'Biaya penjemputan belum dilunasi oleh pelanggan.');
        }

        DB::transaction(function () use ($shipment, $user, $request) {
            $oldValues = $shipment->toArray();

            $shipment->update([
                'pickup_status' => Shipment::PICKUP_COURIER_DISPATCHED,
                'current_status' => Shipment::STATUS_BOOKED,
            ]);

            // Record tracking event
            $shipment->trackingEvents()->create([
                'location_id' => $shipment->origin_location_id,
                'event_time' => Carbon::now(),
                'status' => Shipment::STATUS_BOOKED,
                'location_name' => 'Armada Kurir CargoTrace (' . $shipment->sender_city . ')',
                'latitude' => $shipment->originLocation->latitude ?? -6.2,
                'longitude' => $shipment->originLocation->longitude ?? 106.8,
                'description' => "🚚 Mobil armada kurir CargoTrace telah diberangkatkan dari pangkalan menuju lokasi pelanggan di {$shipment->sender_city} untuk menjemput paket kargo dan membawanya menuju " . ($shipment->closest_port_name ?? 'pelabuhan transit') . ".",
                'created_by' => $user->id,
            ]);

            // Notify Customer
            Notification::create([
                'user_id' => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title' => '🚚 Mobil Penjemput Sedang Menuju Lokasi Anda!',
                'message' => "Armada mobil penjemput CargoTrace telah berangkat menuju lokasi Anda di {$shipment->sender_city}. Paket Anda akan dijemput dan dibawa menuju " . ($shipment->closest_port_name ?? 'pelabuhan terdekat') . ".",
                'is_read' => false,
            ]);

            AuditService::log(
                action: 'DISPATCH_COURIER',
                entityType: Shipment::class,
                entityId: $shipment->id,
                oldValues: $oldValues,
                newValues: $shipment->fresh()->toArray(),
                userId: $user->id,
                ipAddress: $request->ip()
            );
        });

        return back()->with('success', __('cargo.courier_dispatched_success'));
    }

    /**
     * Operator / Admin confirms package picked up and arrived at the Port/Hub.
     */
    public function confirmArrivedHub(Request $request, int $id): RedirectResponse
    {
        $user = Auth::user();
        $shipment = Shipment::findOrFail($id);

        DB::transaction(function () use ($shipment, $user, $request) {
            $oldValues = $shipment->toArray();
            $portName = $shipment->closest_port_name ?? ($shipment->originLocation->name ?? 'Pelabuhan Transit');

            if ($shipment->is_international) {
                // Pastikan phase2_cost dihitung dinamis jika belum ada atau bernilai flat 0
                if (empty($shipment->phase2_cost) || $shipment->phase2_cost <= 0) {
                    $shipment->phase2_cost = self::calculateMaritimePhase2Cost(
                        $shipment->closest_port_name,
                        $shipment->destinationLocation,
                        (float) $shipment->weight_kg
                    );
                }

                $shipment->update([
                    'pickup_status' => Shipment::PICKUP_WAITING_PHASE2_PAYMENT,
                    'current_status' => Shipment::STATUS_PICKED_UP,
                    'phase2_cost' => $shipment->phase2_cost,
                ]);

                $shipment->trackingEvents()->create([
                    'location_id' => $shipment->origin_location_id,
                    'event_time' => Carbon::now(),
                    'status' => Shipment::STATUS_PICKED_UP,
                    'location_name' => $portName,
                    'latitude' => $shipment->originLocation->latitude,
                    'longitude' => $shipment->originLocation->longitude,
                    'description' => "Paket kargo telah diantar oleh kurir armada dan tiba di pelabuhan terdekat: {$portName}. Menunggu pelunasan ongkir pelayaran internasional (Fase 2) oleh pelanggan.",
                    'created_by' => $user->id,
                ]);

                // Notify Customer to pay Phase 2
                Notification::create([
                    'user_id' => $shipment->customer_id,
                    'shipment_id' => $shipment->id,
                    'title' => '🚢 Paket Tiba di ' . $portName . '! Menunggu Pembayaran Fase 2',
                    'message' => "Paket kargo Anda (#{$shipment->shipment_number}) telah tiba di {$portName}. Silakan lakukan pembayaran pelayaran internasional sebesar Rp " . number_format($shipment->phase2_cost, 0, ',', '.') . " agar kapal kargo segera diarahkan ke rute tujuan.",
                    'is_read' => false,
                ]);
            } else {
                $shipment->update([
                    'pickup_status' => Shipment::PICKUP_ARRIVED_AT_HUB,
                    'current_status' => Shipment::STATUS_IN_TRANSIT,
                ]);

                $shipment->trackingEvents()->create([
                    'location_id' => $shipment->origin_location_id,
                    'event_time' => Carbon::now(),
                    'status' => Shipment::STATUS_IN_TRANSIT,
                    'location_name' => $portName,
                    'latitude' => $shipment->originLocation->latitude,
                    'longitude' => $shipment->originLocation->longitude,
                    'description' => "Paket kargo telah tiba di {$portName} dan sedang diproses untuk pengantaran langsung ke tujuan.",
                    'created_by' => $user->id,
                ]);

                Notification::create([
                    'user_id' => $shipment->customer_id,
                    'shipment_id' => $shipment->id,
                    'title' => '📦 Paket Tiba di Hub Distribusi',
                    'message' => "Paket kargo Anda (#{$shipment->shipment_number}) telah tiba di {$portName} dan sedang diproses dalam perjalanan.",
                    'is_read' => false,
                ]);
            }

            AuditService::log(
                action: 'ARRIVED_AT_HUB',
                entityType: Shipment::class,
                entityId: $shipment->id,
                oldValues: $oldValues,
                newValues: $shipment->fresh()->toArray(),
                userId: $user->id,
                ipAddress: $request->ip()
            );
        });

        return back()->with('success', __('cargo.arrived_hub_success'));
    }

    /**
     * Customer pays Phase 2 (International Maritime Freight).
     */
    public function payPhase2(Request $request, int $id): RedirectResponse
    {
        $user = Auth::user();
        $shipment = Shipment::findOrFail($id);

        if (!$user || !$user->isCustomer() || (int) $shipment->customer_id !== (int) $user->id) {
            abort(403, 'Hanya pelanggan pemilik paket yang dapat melakukan pembayaran.');
        }

        if (!$shipment->is_international) {
            return back()->with('info', 'Pengiriman ini adalah domestik, tidak memerlukan pembayaran Fase 2.');
        }

        if ($shipment->phase2_paid) {
            return redirect()->route('pickup.payment', $shipment->id)
                ->with('info', __('cargo.phase2_already_paid'));
        }

        DB::transaction(function () use ($shipment, $user, $request) {
            $oldValues = $shipment->toArray();
            $portName = $shipment->closest_port_name ?? ($shipment->originLocation->name ?? 'Pelabuhan Asal');
            $destName = $shipment->destinationLocation->name ?? 'Pelabuhan Tujuan Internasional';

            // Set to waiting vessel assignment by operator
            $shipment->update([
                'phase2_paid' => true,
                'phase2_paid_at' => Carbon::now(),
                'pickup_status' => Shipment::PICKUP_PAID_PHASE2_WAITING_VESSEL,
                'current_status' => Shipment::STATUS_PICKED_UP,
            ]);

            // Tracking event: Phase 2 Paid, waiting operator to direct ship
            $shipment->trackingEvents()->create([
                'location_id' => $shipment->origin_location_id,
                'event_time' => Carbon::now(),
                'status' => Shipment::STATUS_PICKED_UP,
                'location_name' => $portName,
                'latitude' => $shipment->originLocation->latitude,
                'longitude' => $shipment->originLocation->longitude,
                'description' => "🚢 Pembayaran Fase 2 sebesar Rp " . number_format($shipment->phase2_cost, 0, ',', '.') . " LUNAS. Kontainer siap di dermaga {$portName}. Menunggu operator mengarahkan kapal kargo dan rute pelayaran menuju {$destName}.",
                'created_by' => $user->id,
            ]);

            // Notify Customer
            Notification::create([
                'user_id' => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title' => '🚢 Pembayaran Pelayaran LUNAS!',
                'message' => "Pembayaran Fase 2 sebesar Rp " . number_format($shipment->phase2_cost, 0, ',', '.') . " telah diterima. Operator kami sedang mengarahkan kapal kargo untuk diberangkatkan menuju {$destName}.",
                'is_read' => false,
            ]);

            // Notify Staff (Operator & Admin) to assign vessel
            $staffUsers = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_OPERATOR])->get();
            foreach ($staffUsers as $staff) {
                Notification::create([
                    'user_id' => $staff->id,
                    'shipment_id' => $shipment->id,
                    'title' => '⚓ Siap Arahkan Kapal: ' . $shipment->shipment_number,
                    'message' => "Customer {$shipment->sender_name} telah melunasi Fase 2. Silakan tentukan kapal kargo dan arahkan pelayaran dari {$portName} menuju {$destName}.",
                    'is_read' => false,
                ]);
            }

            AuditService::log(
                action: 'PAYMENT_PHASE2',
                entityType: Shipment::class,
                entityId: $shipment->id,
                oldValues: $oldValues,
                newValues: $shipment->fresh()->toArray(),
                userId: $user->id,
                ipAddress: $request->ip()
            );
        });

        return redirect()->route('pickup.payment', $shipment->id)
            ->with('success', __('cargo.phase2_payment_success'));
    }

    /**
     * Operator / Admin directs and assigns cargo ship & voyage route.
     */
    public function assignVessel(Request $request, int $id): RedirectResponse
    {
        $user = Auth::user();
        $shipment = Shipment::findOrFail($id);

        $validated = $request->validate([
            'carrier_id' => 'required|exists:carriers,id',
            'vessel_name' => 'required|string|max:255',
            'voyage_code' => 'required|string|max:100',
        ]);

        $carrier = Carrier::findOrFail($validated['carrier_id']);
        $portName = $shipment->closest_port_name ?? ($shipment->originLocation->name ?? 'Pelabuhan Asal');
        $destName = $shipment->destinationLocation->name ?? 'Pelabuhan Tujuan';

        DB::transaction(function () use ($shipment, $user, $request, $validated, $carrier, $portName, $destName) {
            $oldValues = $shipment->toArray();

            $shipment->update([
                'carrier_id' => $carrier->id,
                'vessel_name' => $validated['vessel_name'],
                'voyage_code' => $validated['voyage_code'],
                'pickup_status' => Shipment::PICKUP_INTERNATIONAL_IN_TRANSIT,
                'current_status' => Shipment::STATUS_IN_TRANSIT,
            ]);

            $shipment->trackingEvents()->create([
                'location_id' => $shipment->origin_location_id,
                'event_time' => Carbon::now(),
                'status' => Shipment::STATUS_IN_TRANSIT,
                'location_name' => $portName,
                'latitude' => $shipment->originLocation->latitude,
                'longitude' => $shipment->originLocation->longitude,
                'description' => "🚢 Kapal kargo {$validated['vessel_name']} ({$carrier->name}, Voyage: {$validated['voyage_code']}) telah diarahkan oleh Operator dan resmi berlayar dari {$portName} menuju {$destName}.",
                'created_by' => $user->id,
            ]);

            Notification::create([
                'user_id' => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title' => '🚢 Kapal Kargo Resmi Berlayar!',
                'message' => "Kapal {$validated['vessel_name']} ({$carrier->name}) telah diarahkan berlayar membawa paket Anda menuju {$destName}.",
                'is_read' => false,
            ]);

            AuditService::log(
                action: 'ASSIGN_VESSEL',
                entityType: Shipment::class,
                entityId: $shipment->id,
                oldValues: $oldValues,
                newValues: $shipment->fresh()->toArray(),
                userId: $user->id,
                ipAddress: $request->ip()
            );
        });

        return back()->with('success', "Kapal kargo {$validated['vessel_name']} berhasil diarahkan dan kapal resmi berlayar menuju {$destName}!");
    }

    /**
     * Operator / Admin view: "Daftar Paket Mau Dikirim" & Fleet Queue.
     */
    public function operatorQueue(Request $request): View
    {
        $statusFilter = $request->query('status', 'ALL');
        $search = $request->query('search');

        $query = Shipment::with(['customer', 'originLocation', 'destinationLocation', 'carrier'])
            ->whereNotNull('pickup_status')
            ->where('current_status', '!=', Shipment::STATUS_CANCELLED);

        if ($statusFilter !== 'ALL') {
            $query->where('pickup_status', $statusFilter);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                  ->orWhere('sender_name', 'like', "%{$search}%")
                  ->orWhere('sender_city', 'like', "%{$search}%")
                  ->orWhere('cargo_type', 'like', "%{$search}%");
            });
        }

        $shipments = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        $counts = [
            'all' => Shipment::whereNotNull('pickup_status')->where('current_status', '!=', Shipment::STATUS_CANCELLED)->count(),
            'waiting_dispatch' => Shipment::where('pickup_status', Shipment::PICKUP_PAID_WAITING_DISPATCH)->where('current_status', '!=', Shipment::STATUS_CANCELLED)->count(),
            'dispatched' => Shipment::where('pickup_status', Shipment::PICKUP_COURIER_DISPATCHED)->where('current_status', '!=', Shipment::STATUS_CANCELLED)->count(),
            'waiting_phase2' => Shipment::where('pickup_status', Shipment::PICKUP_WAITING_PHASE2_PAYMENT)->where('current_status', '!=', Shipment::STATUS_CANCELLED)->count(),
            'waiting_vessel' => Shipment::where('pickup_status', Shipment::PICKUP_PAID_PHASE2_WAITING_VESSEL)->where('current_status', '!=', Shipment::STATUS_CANCELLED)->count(),
            'in_transit' => Shipment::where('pickup_status', Shipment::PICKUP_INTERNATIONAL_IN_TRANSIT)->where('current_status', '!=', Shipment::STATUS_CANCELLED)->count(),
        ];

        $carriers = Carrier::where('is_active', true)->get();

        return view('operator.queue', compact('shipments', 'counts', 'statusFilter', 'carriers', 'search'));
    }

    /**
     * Admin Financial Revenue Ledger.
     */
    public function financialReport(Request $request): View
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $phaseFilter = $request->query('phase', 'ALL');

        $query = Shipment::with(['customer', 'originLocation', 'destinationLocation', 'carrier'])
            ->where(function($q) {
                $q->where('phase1_paid', true)
                  ->orWhere('phase2_paid', true);
            });

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        if ($phaseFilter === 'PHASE1') {
            $query->where('phase1_paid', true);
        } elseif ($phaseFilter === 'PHASE2') {
            $query->where('phase2_paid', true);
        }

        $allPaidShipments = (clone $query)->get();

        $totalPhase1 = $allPaidShipments->where('phase1_paid', true)->sum('phase1_cost');
        $totalPhase2 = $allPaidShipments->where('phase2_paid', true)->sum('phase2_cost');
        $totalRevenue = $totalPhase1 + $totalPhase2;

        $shipments = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.finance', compact(
            'shipments',
            'totalPhase1',
            'totalPhase2',
            'totalRevenue',
            'startDate',
            'endDate',
            'phaseFilter'
        ));
    }

    /**
     * Hitung tarif maritim internasional Fase 2 secara dinamis
     * Berdasarkan pelabuhan keberangkatan, lokasi tujuan, dan berat kargo.
     */
    public static function calculateMaritimePhase2Cost(?string $originPortName, ?Location $destLocation, float $weightKg = 10.0): float
    {
        if (!$destLocation) {
            return 2500000.00;
        }

        // Koordinat pelabuhan asal Indonesia
        $originCoordinates = [
            'Port of Tanjung Priok (Jakarta, IDTPP)' => ['lat' => -6.1033, 'lng' => 106.8827, 'name' => 'Tanjung Priok, Jakarta'],
            'Port of Tanjung Perak (Surabaya, IDSUB)' => ['lat' => -7.1995, 'lng' => 112.7303, 'name' => 'Tanjung Perak, Surabaya'],
            'Port of Belawan (Medan, IDBLW)' => ['lat' => 3.7842, 'lng' => 98.6833, 'name' => 'Belawan, Medan'],
            'Port of Tanjung Emas (Semarang, IDSRG)' => ['lat' => -6.9536, 'lng' => 110.4208, 'name' => 'Tanjung Emas, Semarang'],
            'Port of Makassar (Makassar, IDMAK)' => ['lat' => -5.1213, 'lng' => 119.4116, 'name' => 'Makassar'],
            'Port of Batu Ampar (Batam, IDBTM)' => ['lat' => 1.1578, 'lng' => 103.9961, 'name' => 'Batu Ampar, Batam'],
            'Port of Singapore (Pasir Panjang Terminal, SGSIN)' => ['lat' => 1.2842, 'lng' => 103.8010, 'name' => 'Singapore'],
        ];

        $originCoord = null;
        if ($originPortName && isset($originCoordinates[$originPortName])) {
            $originCoord = $originCoordinates[$originPortName];
        } else {
            // Default jika tidak cocok string: cari kata kunci atau default ke Tanjung Priok
            foreach ($originCoordinates as $name => $coord) {
                if ($originPortName && str_contains($originPortName, $coord['name'])) {
                    $originCoord = $coord;
                    break;
                }
            }
            if (!$originCoord) {
                $originCoord = $originCoordinates['Port of Tanjung Priok (Jakarta, IDTPP)'];
            }
        }

        $destLat = (float) $destLocation->latitude;
        $destLng = (float) $destLocation->longitude;

        // Hitung jarak Haversine maritim
        $earthRadiusKm = 6371;
        $dLat = deg2rad($destLat - $originCoord['lat']);
        $dLng = deg2rad($destLng - $originCoord['lng']);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($originCoord['lat'])) * cos(deg2rad($destLat)) *
             sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distanceKm = $earthRadiusKm * $c;

        // Formula tarif logistik maritim internasional yang realistis:
        // 1. Biaya Dasar Dermaga / Ocean Freight Handling Base: Rp 1.200.000
        // 2. Biaya Tempuh Samudra: Rp 650 per km jarak laut
        // 3. Biaya Muatan Kargo: Rp 1.500 per kg
        $baseFee = 1200000.00;
        $distanceFee = $distanceKm * 650.00;
        $weightFee = max(1.0, $weightKg) * 1500.00;

        $totalCost = $baseFee + $distanceFee + $weightFee;

        // Bulatkan ke kelipatan Rp 10.000 terdekat untuk tarif yang rapi
        $roundedCost = round($totalCost / 10000) * 10000;

        // Batas minimal rasional Rp 1.500.000
        return max(1500000.00, $roundedCost);
    }
}
