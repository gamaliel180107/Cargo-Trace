<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTrackingEventRequest;
use App\Http\Resources\TrackingEventResource;
use App\Models\Shipment;
use App\Services\TrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TrackingApiController extends Controller
{
    public function __construct(
        protected TrackingService $trackingService
    ) {}

    /**
     * Get historical tracking timeline checkpoints for a shipment.
     */
    public function index(Request $request, int|string $id): AnonymousResourceCollection
    {
        $shipment = Shipment::findOrFail($id);
        $this->authorize('view', $shipment);

        $events = $shipment->trackingEvents()
            ->with(['location', 'creator'])
            ->orderBy('event_time', 'asc')
            ->get();

        return TrackingEventResource::collection($events);
    }

    /**
     * Record a new tracking checkpoint event for a shipment.
     */
    public function store(StoreTrackingEventRequest $request, int|string $id): JsonResponse
    {
        $shipment = Shipment::findOrFail($id);
        $this->authorize('addTracking', $shipment);

        $event = $this->trackingService->addTrackingEvent(
            shipment: $shipment,
            data: $request->validated(),
            userId: $request->user()->id,
            ipAddress: $request->ip()
        );

        $event->load(['location', 'creator']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Tracking checkpoint recorded successfully',
            'data'    => new TrackingEventResource($event),
        ], 201);
    }
}
