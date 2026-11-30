<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLocationRequest;
use App\Http\Resources\LocationResource;
use App\Models\Location;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LocationApiController extends Controller
{
    /**
     * List all locations / nodes.
     */
    public function index(): AnonymousResourceCollection
    {
        $locations = Location::orderBy('country')->orderBy('city')->get();

        return LocationResource::collection($locations);
    }

    /**
     * Create a new logistics location node (Admin only).
     */
    public function store(StoreLocationRequest $request): JsonResponse
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Forbidden. Admin privileges required.'], 403);
        }

        $location = Location::create($request->validated());

        return response()->json([
            'status'  => 'success',
            'message' => 'Location created successfully',
            'data'    => new LocationResource($location),
        ], 201);
    }
}
