<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Services\ExternalApiService;
use Illuminate\Http\Request;

class TrackingWebController extends Controller
{
    protected ExternalApiService $externalApiService;

    public function __construct(ExternalApiService $externalApiService)
    {
        $this->externalApiService = $externalApiService;
    }

    public function index(Request $request)
    {
        $trackingNumber = $request->query('tracking_number');
        $shipment = null;
        $searched = false;
        $mapData = null;
        $weatherData = null;

        try {
            if ($trackingNumber) {
                $searched = true;
                $shipment = Shipment::with([
                    'carrier',
                    'originLocation',
                    'destinationLocation',
                    'items',
                    'trackingEvents' => function ($q) {
                        $q->with('location', 'creator')->orderBy('occurred_at', 'desc');
                    },
                    'exceptions' => function ($q) {
                        $q->with('reporter', 'resolver');
                    }
                ])->where('tracking_number', trim($trackingNumber))->first();

                if ($shipment) {
                    $mapData = $this->externalApiService->getMapData($shipment);
                    $currLat = $mapData['current_position']['latitude'];
                    $currLng = $mapData['current_position']['longitude'];
                    $weatherData = $this->externalApiService->getCurrentWeather($currLat, $currLng);
                }
            }

            // Global Active Fleet Dataset for the Global Live Map Section
            $globalShipments = Shipment::with([
                'carrier',
                'originLocation',
                'destinationLocation',
                'trackingEvents' => function ($q) {
                    $q->with('location')->orderBy('occurred_at', 'asc');
                }
            ])->where('status', '!=', 'cancelled')->get();

            $globalMapRoutes = [];
            foreach ($globalShipments as $s) {
                $data = $this->externalApiService->getMapData($s);
                $globalMapRoutes[] = [
                    'id' => $s->id,
                    'tracking_number' => $s->tracking_number,
                    'carrier' => $s->carrier->name ?? 'CargoTrace',
                    'status' => $s->status,
                    'origin' => $s->originLocation->name ?? $s->sender_name,
                    'destination' => $s->destinationLocation->name ?? $s->recipient_name,
                    'is_delayed' => (bool) $s->is_delayed,
                    'delay_hours' => $s->delay_hours,
                    'delay_severity' => $s->delay_severity,
                    'polyline' => $data['polyline'],
                    'points' => $data['points'],
                ];
            }
        } catch (\Exception $e) {
            // Graceful fallback if database in serverless container is initializing
            $globalMapRoutes = [];
            \Log::warning('Tracking query exception: ' . $e->getMessage());
        }

        return view('welcome', compact('shipment', 'trackingNumber', 'searched', 'mapData', 'weatherData', 'globalMapRoutes', 'globalShipments'));
    }
}
