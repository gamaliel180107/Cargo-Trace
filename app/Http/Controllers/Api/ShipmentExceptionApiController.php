<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExceptionRequest;
use App\Http\Requests\ResolveExceptionRequest;
use App\Http\Resources\ShipmentExceptionResource;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ShipmentExceptionApiController extends Controller
{
    public function __construct(
        protected ExceptionService $exceptionService
    ) {}

    /**
     * List exceptions for a specific shipment.
     */
    public function index(Request $request, int|string $shipmentId): AnonymousResourceCollection
    {
        $shipment = Shipment::findOrFail($shipmentId);
        $this->authorize('view', $shipment);

        $exceptions = $shipment->exceptions()
            ->with(['resolver'])
            ->orderBy('detected_at', 'desc')
            ->get();

        return ShipmentExceptionResource::collection($exceptions);
    }

    /**
     * Report a new operational exception on a shipment.
     */
    public function store(StoreExceptionRequest $request, int|string $shipmentId): JsonResponse
    {
        $shipment = Shipment::findOrFail($shipmentId);
        $this->authorize('manageExceptions', $shipment);

        $exception = $this->exceptionService->reportException(
            shipment: $shipment,
            data: $request->validated(),
            reportedBy: $request->user()->id,
            ipAddress: $request->ip()
        );

        return response()->json([
            'status'  => 'success',
            'message' => 'Shipment exception reported successfully',
            'data'    => new ShipmentExceptionResource($exception),
        ], 201);
    }

    /**
     * Resolve an exception.
     */
    public function resolve(ResolveExceptionRequest $request, int|string $id): JsonResponse
    {
        $exception = ShipmentException::findOrFail($id);
        $this->authorize('resolve', $exception);

        $resolved = $this->exceptionService->resolveException(
            exception: $exception,
            resolutionNotes: $request->validated('resolution_notes'),
            resolvedBy: $request->user()->id,
            ipAddress: $request->ip()
        );

        $resolved->load('resolver');

        return response()->json([
            'status'  => 'success',
            'message' => 'Shipment exception resolved successfully',
            'data'    => new ShipmentExceptionResource($resolved),
        ], 200);
    }
}
