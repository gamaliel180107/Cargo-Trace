<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCarrierRequest;
use App\Http\Resources\CarrierResource;
use App\Models\Carrier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CarrierApiController extends Controller
{
    /**
     * List all carriers.
     */
    public function index(): AnonymousResourceCollection
    {
        $carriers = Carrier::orderBy('name')->get();

        return CarrierResource::collection($carriers);
    }

    /**
     * Create a new carrier (Admin only).
     */
    public function store(StoreCarrierRequest $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admin privileges required.'], 403);
        }

        $carrier = Carrier::create($request->validated());

        return response()->json([
            'status'  => 'success',
            'message' => 'Carrier created successfully',
            'data'    => new CarrierResource($carrier),
        ], 201);
    }
}
