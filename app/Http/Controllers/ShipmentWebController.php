<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\User;
use App\Models\ShipmentException;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use App\Services\ExceptionService;
use App\Services\ExternalApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

class ShipmentWebController extends Controller
{
    public function __construct(
        protected ShipmentService $shipmentService,
        protected TrackingService $trackingService,
        protected ExceptionService $exceptionService,
        protected ExternalApiService $externalApiService
    ) {}

    /**
     * Display a filtered, sorted, paginated list of shipments.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = Shipment::query()->with([
            'customer',
            'carrier',
            'originLocation',
            'destinationLocation',
            'latestTrackingEvent',
        ]);

        // Customer RBAC data scoping
        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        // Search & Filters
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                  ->orWhere('cargo_type', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('current_status', $status);
        }

        if ($carrierId = $request->input('carrier_id')) {
            $query->where('carrier_id', $carrierId);
        }

        if ($originId = $request->input('origin_location_id')) {
            $query->where('origin_location_id', $originId);
        }

        if ($destinationId = $request->input('destination_location_id')) {
            $query->where('destination_location_id', $destinationId);
        }

        if ($request->filled('is_delayed')) {
            $query->where('is_delayed', filter_var($request->input('is_delayed'), FILTER_VALIDATE_BOOLEAN));
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('expected_departure', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('expected_arrival', '<=', $dateTo);
        }

        // Sorting
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $allowedSorts = ['id', 'shipment_number', 'expected_departure', 'expected_arrival', 'current_status', 'delay_hours', 'created_at'];

        if (in_array($sortBy, $allowedSorts, true)) {
            $query->orderBy($sortBy, strtolower($sortOrder) === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest();
        }

        $shipments = $query->paginate(10)->withQueryString();

        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::orderBy('country')->orderBy('city')->get();

        return view('shipments.index', compact('shipments', 'carriers', 'locations'));
    }

    /**
     * Show form for creating a new shipment.
     */
    public function create(): View
    {
        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $customers = User::where('role', User::ROLE_CUSTOMER)->orderBy('name')->get();

        // Titik Asal: HANYA pelabuhan / bandara di Indonesia
        $originLocations = Location::where('country', 'Indonesia')
            ->orderBy('city')
            ->get();

        // Titik Tujuan: SAMA DENGAN menu Antar Barang (Indonesia + 10 Negara ASEAN)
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

        $destinationLocations = Location::whereIn('country', $allowedCountries)
            ->orderBy('country')
            ->orderBy('city')
            ->get();

        return view('shipments.create', compact('carriers', 'customers', 'originLocations', 'destinationLocations'));
    }

    /**
     * Store newly created shipment using ShipmentService.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'customer_id'             => ['nullable', 'exists:users,id'],
            'carrier_id'              => ['required', 'exists:carriers,id'],
            'origin_location_id'      => ['required', 'exists:locations,id'],
            'destination_location_id' => ['required', 'exists:locations,id', 'different:origin_location_id'],
            'cargo_type'              => ['required', 'string', 'max:255'],
            'weight_kg'               => ['required', 'numeric', 'min:0.1'],
            'volume_cbm'              => ['nullable', 'numeric', 'min:0.01'],
            'expected_departure'      => ['required', 'date'],
            'expected_arrival'        => ['required', 'date', 'after:expected_departure'],
            'items'                   => ['nullable', 'array'],
        ]);

        if ($user->isCustomer()) {
            $validated['customer_id'] = $user->id;
        } elseif (empty($validated['customer_id'])) {
            $validated['customer_id'] = $user->id;
        }

        try {
            $shipment = $this->shipmentService->createShipment(
                data: $validated,
                userId: $user->id,
                ipAddress: $request->ip()
            );

            return redirect()->route('shipments.show', $shipment->id)
                ->with('success', "Shipment #{$shipment->shipment_number} successfully registered!");
        } catch (Throwable $e) {
            return back()->withInput()->with('error', 'Error creating shipment: ' . $e->getMessage());
        }
    }

    /**
     * Display shipment detail page with interactive Leaflet.js map, live weather, and timeline.
     */
    public function show(int|string $id): View
    {
        $shipment = Shipment::with([
            'customer',
            'carrier',
            'originLocation',
            'destinationLocation',
            'items',
            'trackingEvents.location',
            'trackingEvents.creator',
            'exceptions.resolver',
        ])->findOrFail($id);

        $this->authorize('view', $shipment);

        // Fetch operational weather telemetry from ExternalApiService
        $weatherData = $this->externalApiService->getShipmentCurrentWeather($shipment);

        // Prepare Map Coordinates Payload (Origin -> Checkpoints with Lat/Lng -> Destination)
        $routePoints = [];

        // Origin Point
        if ($shipment->originLocation) {
            $routePoints[] = [
                'type'          => 'ORIGIN',
                'location_name' => "{$shipment->originLocation->name}, {$shipment->originLocation->city}",
                'lat'           => (float) $shipment->originLocation->latitude,
                'lng'           => (float) $shipment->originLocation->longitude,
                'time'          => $shipment->expected_departure?->format('d M Y H:i'),
                'status'        => 'ORIGIN',
            ];
        }

        // Checkpoints
        foreach ($shipment->trackingEvents as $ev) {
            if ($ev->latitude && $ev->longitude) {
                $routePoints[] = [
                    'type'          => $ev->is_exception ? 'EXCEPTION' : 'CHECKPOINT',
                    'location_name' => $ev->location_name,
                    'lat'           => (float) $ev->latitude,
                    'lng'           => (float) $ev->longitude,
                    'time'          => $ev->event_time?->format('d M Y H:i'),
                    'status'        => $ev->status,
                    'description'   => $ev->description,
                ];
            }
        }

        // Destination Point
        if ($shipment->destinationLocation) {
            $routePoints[] = [
                'type'          => 'DESTINATION',
                'location_name' => "{$shipment->destinationLocation->name}, {$shipment->destinationLocation->city}",
                'lat'           => (float) $shipment->destinationLocation->latitude,
                'lng'           => (float) $shipment->destinationLocation->longitude,
                'time'          => $shipment->expected_arrival?->format('d M Y H:i'),
                'status'        => 'DESTINATION',
            ];
        }

        $locations = Location::orderBy('name')->get();
        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $allowedTransitions = config("cargotrace.allowed_transitions.{$shipment->current_status}", []);

        return view('shipments.show', compact('shipment', 'weatherData', 'routePoints', 'locations', 'carriers', 'allowedTransitions'));
    }

    /**
     * Advance status from the web interface.
     */
    public function updateStatus(Request $request, int|string $id): RedirectResponse
    {
        $shipment = Shipment::findOrFail($id);
        $this->authorize('update', $shipment);

        $validated = $request->validate([
            'current_status' => ['required', 'string'],
            'location_id'    => ['nullable', 'exists:locations,id'],
            'description'    => ['nullable', 'string', 'max:1000'],
            'delay_reason'   => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->shipmentService->transitionStatus(
                shipment: $shipment,
                newStatus: $validated['current_status'],
                context: $validated,
                userId: Auth::id(),
                ipAddress: $request->ip()
            );

            return redirect()->route('shipments.show', $shipment->id)
                ->with('success', "Shipment status successfully transitioned to {$validated['current_status']}.");
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Add tracking checkpoint event from the web interface.
     */
    public function addTracking(Request $request, int|string $id): RedirectResponse
    {
        $shipment = Shipment::findOrFail($id);
        $this->authorize('addTracking', $shipment);

        $validated = $request->validate([
            'status'            => ['required', 'string'],
            'event_time'        => ['nullable', 'date'],
            'location_id'       => ['nullable', 'exists:locations,id'],
            'location_name'     => ['nullable', 'string', 'max:255'],
            'latitude'          => ['nullable', 'numeric'],
            'longitude'         => ['nullable', 'numeric'],
            'description'       => ['required', 'string', 'max:1000'],
            'is_exception'      => ['nullable', 'boolean'],
            'estimated_arrival' => ['nullable', 'date'],
        ]);

        try {
            $this->trackingService->addTrackingEvent(
                shipment: $shipment,
                data: $validated,
                userId: Auth::id(),
                ipAddress: $request->ip()
            );

            return redirect()->route('shipments.show', $shipment->id)
                ->with('success', 'Tracking checkpoint logged successfully.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Report an operational exception from the web interface.
     */
    public function addException(Request $request, int|string $id): RedirectResponse
    {
        $shipment = Shipment::findOrFail($id);
        $this->authorize('manageExceptions', $shipment);

        $validated = $request->validate([
            'exception_type'     => ['required', 'string', 'in:CUSTOMS_HOLD,WEATHER_DELAY,PORT_CONGESTION,DAMAGED,MISROUTED,DOCUMENTATION_ISSUE'],
            'severity'           => ['required', 'string', 'in:LOW,MEDIUM,HIGH'],
            'description'        => ['required', 'string', 'max:1000'],
            'delay_hours_impact' => ['nullable', 'numeric', 'min:0'],
        ]);

        try {
            $this->exceptionService->reportException(
                shipment: $shipment,
                data: $validated,
                reportedBy: Auth::id(),
                ipAddress: $request->ip()
            );

            return redirect()->route('shipments.show', $shipment->id)
                ->with('success', "Operational exception {$validated['exception_type']} registered.");
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Resolve an operational exception from the web interface.
     */
    public function resolveException(Request $request, int|string $id): RedirectResponse
    {
        $exception = ShipmentException::findOrFail($id);
        $this->authorize('resolve', $exception);

        $validated = $request->validate([
            'resolution_notes' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        try {
            $this->exceptionService->resolveException(
                exception: $exception,
                resolutionNotes: $validated['resolution_notes'],
                resolvedBy: Auth::id(),
                ipAddress: $request->ip()
            );

            return redirect()->route('shipments.show', $exception->shipment_id)
                ->with('success', "Exception {$exception->exception_type} successfully resolved.");
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Cancel an active shipment.
     * Allowed for:
     * - The customer who owns the shipment (if not yet delivered or cancelled)
     * - Logistics operators and administrators
     */
    public function cancel(Request $request, int|string $id): RedirectResponse
    {
        $user = Auth::user();
        $shipment = Shipment::findOrFail($id);

        // Authorization check: Customer can only cancel their own shipment, staff can cancel any
        if ($user->isCustomer() && $shipment->customer_id !== $user->id) {
            abort(403, 'Anda tidak memiliki hak untuk membatalkan pengiriman ini.');
        }

        // Cannot cancel if already in terminal state
        if ($shipment->isTerminal()) {
            return back()->with('error', 'Pengiriman yang sudah Terkirim (Delivered) atau sudah Dibatalkan tidak dapat diubah lagi.');
        }

        $reason = $request->input('cancel_reason', 'Dibatalkan atas permintaan pengguna.');

        try {
            $this->shipmentService->transitionStatus(
                shipment: $shipment,
                newStatus: Shipment::STATUS_CANCELLED,
                context: [
                    'description' => "Pengiriman dibatalkan. Alasan: {$reason}",
                    'delay_reason' => $reason,
                ],
                userId: $user->id,
                ipAddress: $request->ip()
            );

            // Update pickup_status to null or CANCELLED so it is removed from fleet pickup queue
            $shipment->update([
                'pickup_status' => null,
            ]);

            // Notify customer if cancelled by staff, or staff if cancelled by customer
            \App\Models\Notification::create([
                'user_id' => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'title' => "❌ Pengiriman #{$shipment->shipment_number} Dibatalkan",
                'message' => "Pengiriman kargo Anda telah resmi dibatalkan. Keterangan: {$reason}",
                'is_read' => false,
            ]);

            return back()->with('success', "Pengiriman #{$shipment->shipment_number} berhasil dibatalkan.");
        } catch (Throwable $e) {
            return back()->with('error', 'Gagal membatalkan pengiriman: ' . $e->getMessage());
        }
    }
}
