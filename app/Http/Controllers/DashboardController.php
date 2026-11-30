<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\Carrier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the operational visibility dashboard with dynamic database metrics and charts.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        $query = Shipment::query();

        // Customer RBAC data isolation
        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        // Live Aggregations
        $totalShipments = (clone $query)->count();
        $inTransitCount = (clone $query)->whereIn('current_status', [
            Shipment::STATUS_PICKED_UP,
            Shipment::STATUS_IN_TRANSIT,
        ])->count();
        $deliveredCount = (clone $query)->where('current_status', Shipment::STATUS_DELIVERED)->count();
        $delayedCount = (clone $query)->where('is_delayed', true)->count();

        // Exceptions Aggregation
        $exceptionsQuery = ShipmentException::whereIn('status', [
            ShipmentException::STATUS_OPEN,
            ShipmentException::STATUS_INVESTIGATING,
        ]);

        if ($user->isCustomer()) {
            $exceptionsQuery->whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            });
        }
        $openExceptionsCount = $exceptionsQuery->count();

        // Percentage Rates
        $delayRate = $totalShipments > 0 ? round(($delayedCount / $totalShipments) * 100, 1) : 0.0;
        $exceptionRate = $totalShipments > 0 ? round(($openExceptionsCount / $totalShipments) * 100, 1) : 0.0;

        // Recent Shipments
        $recentShipments = (clone $query)->with([
            'originLocation',
            'destinationLocation',
            'carrier',
            'customer',
            'latestTrackingEvent',
        ])->latest()->take(6)->get();

        // Chart.js Data: Status Breakdown
        $statusCounts = [
            'CREATED'    => (clone $query)->where('current_status', Shipment::STATUS_CREATED)->count(),
            'BOOKED'     => (clone $query)->where('current_status', Shipment::STATUS_BOOKED)->count(),
            'PICKED_UP'  => (clone $query)->where('current_status', Shipment::STATUS_PICKED_UP)->count(),
            'IN_TRANSIT' => (clone $query)->where('current_status', Shipment::STATUS_IN_TRANSIT)->count(),
            'DELIVERED'  => $deliveredCount,
            'CANCELLED'  => (clone $query)->where('current_status', Shipment::STATUS_CANCELLED)->count(),
        ];

        // Chart.js Data: Carrier Share
        $carrierStats = Carrier::where('is_active', true)
            ->withCount(['shipments' => function ($q) use ($user) {
                if ($user->isCustomer()) {
                    $q->where('customer_id', $user->id);
                }
            }])
            ->get()
            ->filter(fn ($c) => $c->shipments_count > 0 || !$user->isCustomer());

        return view('dashboard', compact(
            'totalShipments',
            'inTransitCount',
            'deliveredCount',
            'delayedCount',
            'openExceptionsCount',
            'delayRate',
            'exceptionRate',
            'recentShipments',
            'statusCounts',
            'carrierStats'
        ));
    }
}
