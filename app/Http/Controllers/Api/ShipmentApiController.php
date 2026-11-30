<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Http\Resources\ShipmentResource;
use App\Models\Shipment;
use App\Services\ShipmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ShipmentApiController extends Controller
{
    public function __construct(
        protected ShipmentService $shipmentService
    ) {}

    /**
     * List shipments with server-side filters, sorting, search, and pagination.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $query = Shipment::query()->with([
            'customer',
            'carrier',
            'originLocation',
            'destinationLocation',
            'latestTrackingEvent'
        ]);

        // Customer RBAC data scoping
        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        // Server-side Filters
        if ($search = $request->input('search') ?? $request->input('shipment_number')) {
            $query->where(function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                  ->orWhere('cargo_type', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status') ?? $request->input('current_status')) {
            $query->where('current_status', $status);
        }

        if ($carrierId = $request->input('carrier_id')) {
            $query->where('carrier_id', $carrierId);
        }

        if ($originId = $request->input('origin_location_id') ?? $request->input('origin')) {
            $query->where('origin_location_id', $originId);
        }

        if ($destinationId = $request->input('destination_location_id') ?? $request->input('destination')) {
            $query->where('destination_location_id', $destinationId);
        }

        if ($request->has('is_delayed')) {
            $isDelayed = filter_var($request->input('is_delayed'), FILTER_VALIDATE_BOOLEAN);
            $query->where('is_delayed', $isDelayed);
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

        $perPage = min(max((int) $request->input('per_page', 15), 1), 100);
        $shipments = $query->paginate($perPage);

        return ShipmentResource::collection($shipments);
    }

    /**
     * Create a new shipment order.
     */
    public function store(StoreShipmentRequest $request): JsonResponse
    {
        $this->authorize('create', Shipment::class);

        $payload = $request->validated();
        $user = $request->user();

        // Customer can only create shipments for themselves
        if ($user->isCustomer()) {
            $payload['customer_id'] = $user->id;
        } elseif (empty($payload['customer_id'])) {
            $payload['customer_id'] = $user->id;
        }

        $shipment = $this->shipmentService->createShipment(
            data: $payload,
            userId: $user->id,
            ipAddress: $request->ip()
        );

        $shipment->load(['customer', 'carrier', 'originLocation', 'destinationLocation', 'items']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Shipment created successfully',
            'data'    => new ShipmentResource($shipment),
        ], 201);
    }

    /**
     * Display the specified shipment details.
     */
    public function show(Request $request, int|string $id): JsonResponse
    {
        $shipment = Shipment::with([
            'customer',
            'carrier',
            'originLocation',
            'destinationLocation',
            'items',
            'trackingEvents.location',
            'trackingEvents.creator',
            'exceptions.resolver'
        ])->findOrFail($id);

        $this->authorize('view', $shipment);

        return response()->json([
            'status' => 'success',
            'data'   => new ShipmentResource($shipment),
        ], 200);
    }

    /**
     * Update an existing shipment.
     */
    public function update(UpdateShipmentRequest $request, int|string $id): JsonResponse
    {
        $shipment = Shipment::findOrFail($id);
        $this->authorize('update', $shipment);

        $updated = $this->shipmentService->updateShipment(
            shipment: $shipment,
            data: $request->validated(),
            userId: $request->user()->id,
            ipAddress: $request->ip()
        );

        $updated->load(['customer', 'carrier', 'originLocation', 'destinationLocation']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Shipment updated successfully',
            'data'    => new ShipmentResource($updated),
        ], 200);
    }

    /**
     * Delete a shipment (Admin only).
     */
    public function destroy(Request $request, int|string $id): JsonResponse
    {
        $shipment = Shipment::findOrFail($id);
        $this->authorize('delete', $shipment);

        $shipment->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Shipment deleted successfully',
        ], 200);
    }
}
