<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Services\ExternalApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TrackingWebController extends Controller
{
    public function __construct(
        protected ExternalApiService $externalApiService
    ) {}

    /**
     * Display package tracking search page and shipment journey details.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $trackingNumber = trim($request->input('number', ''));
        $shipment = null;
        $weatherData = null;
        $routePoints = [];
        $errorMessage = null;

        // Fetch recent shipments of the current user for quick 1-click tracking
        $quickShipmentsQuery = Shipment::query()->latest();
        if ($user && $user->isCustomer()) {
            $quickShipmentsQuery->where('customer_id', $user->id);
        }
        $quickShipments = $quickShipmentsQuery->take(6)->get();

        if (!empty($trackingNumber)) {
            $query = Shipment::with([
                'customer',
                'carrier',
                'originLocation',
                'destinationLocation',
                'items',
                'trackingEvents.location',
                'trackingEvents.creator',
                'exceptions',
            ])->where('shipment_number', $trackingNumber);

            // Scope for customer RBAC
            if ($user && $user->isCustomer()) {
                $query->where('customer_id', $user->id);
            }

            $shipment = $query->first();

            if (!$shipment) {
                $existsElsewhere = Shipment::where('shipment_number', $trackingNumber)->exists();
                if ($existsElsewhere && $user && $user->isCustomer()) {
                    $errorMessage = __('cargo.tracking_forbidden');
                } else {
                    $errorMessage = __('cargo.shipment_not_found');
                }
            } else {
                $weatherData = $this->externalApiService->getShipmentCurrentWeather($shipment);

                // Origin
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

                // Destination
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
            }
        }

        return view('tracking.index', compact(
            'trackingNumber',
            'shipment',
            'weatherData',
            'routePoints',
            'errorMessage',
            'quickShipments'
        ));
    }
}
