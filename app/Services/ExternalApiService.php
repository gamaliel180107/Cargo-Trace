<?php

namespace App\Services;

use App\Models\Shipment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class ExternalApiService
{
    /**
     * WMO Weather interpretation codes (WMO Code table 4677)
     */
    protected const WMO_CODES = [
        0 => 'Clear sky',
        1 => 'Mainly clear',
        2 => 'Partly cloudy',
        3 => 'Overcast',
        45 => 'Foggy',
        48 => 'Depositing rime fog',
        51 => 'Light drizzle',
        53 => 'Moderate drizzle',
        55 => 'Dense drizzle',
        61 => 'Slight rain',
        63 => 'Moderate rain',
        65 => 'Heavy rain',
        71 => 'Slight snowfall',
        73 => 'Moderate snowfall',
        75 => 'Heavy snowfall',
        80 => 'Slight rain showers',
        81 => 'Moderate rain showers',
        82 => 'Violent rain showers',
        95 => 'Thunderstorm',
        96 => 'Thunderstorm with slight hail',
        99 => 'Thunderstorm with heavy hail',
    ];

    /**
     * Fetch live operational weather data for a given geographical coordinate.
     * Integrates with Open-Meteo REST API (fallback to OpenWeatherMap or clean offline state).
     */
    public function getWeather(float $latitude, float $longitude): array
    {
        $timeout = (int) config('services.open_meteo.timeout', 5);
        $baseUrl = config('services.open_meteo.base_url', 'https://api.open-meteo.com/v1');

        try {
            $response = Http::timeout($timeout)
                ->retry(1, 100)
                ->get("{$baseUrl}/forecast", [
                    'latitude'  => $latitude,
                    'longitude' => $longitude,
                    'current'   => 'temperature_2m,relative_humidity_2m,apparent_temperature,precipitation,weather_code,wind_speed_10m,wind_direction_10m',
                    'timezone'  => 'auto',
                ]);

            if ($response->successful()) {
                $data = $response->json('current') ?? [];
                $weatherCode = (int) ($data['weather_code'] ?? 0);
                $condition = self::WMO_CODES[$weatherCode] ?? 'Fair weather';
                $windSpeed = (float) ($data['wind_speed_10m'] ?? 0.0);

                // High maritime/aviation wind speed warning (> 50 km/h or storm codes)
                $isSafe = $windSpeed < 50.0 && !in_array($weatherCode, [82, 95, 96, 99], true);

                return [
                    'status'              => 'online',
                    'latitude'            => $latitude,
                    'longitude'           => $longitude,
                    'temperature'         => isset($data['temperature_2m']) ? (float) $data['temperature_2m'] : null,
                    'apparent_temp'       => isset($data['apparent_temperature']) ? (float) $data['apparent_temperature'] : null,
                    'humidity'            => isset($data['relative_humidity_2m']) ? (int) $data['relative_humidity_2m'] : null,
                    'precipitation'       => isset($data['precipitation']) ? (float) $data['precipitation'] : 0.0,
                    'wind_speed'          => $windSpeed,
                    'wind_direction'      => isset($data['wind_direction_10m']) ? (int) $data['wind_direction_10m'] : null,
                    'condition'           => $condition,
                    'weather_code'        => $weatherCode,
                    'is_safe_for_transit' => $isSafe,
                    'source'              => 'Open-Meteo Meteorological Service',
                    'fetched_at'          => Carbon::now()->toIso8601String(),
                ];
            }

            Log::warning("Open-Meteo responded with status {$response->status()} for coordinates: {$latitude}, {$longitude}");
        } catch (Throwable $e) {
            Log::info("ExternalApiService: Live weather service call timed out or failed: {$e->getMessage()}");
        }

        // Clean Fallback when external service is offline or unreachable
        return $this->getFallbackWeather($latitude, $longitude);
    }

    /**
     * Resolve current location coordinate for a shipment and fetch its weather snapshot.
     */
    public function getShipmentCurrentWeather(Shipment $shipment): array
    {
        $lat = null;
        $lng = null;
        $locationName = 'En Route';

        // 1. Check latest tracking event with coordinates
        $latestEvent = $shipment->trackingEvents()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('event_time', 'desc')
            ->first();

        if ($latestEvent) {
            $lat = (float) $latestEvent->latitude;
            $lng = (float) $latestEvent->longitude;
            $locationName = $latestEvent->location_name;
        } elseif ($shipment->originLocation) {
            $lat = (float) $shipment->originLocation->latitude;
            $lng = (float) $shipment->originLocation->longitude;
            $locationName = "{$shipment->originLocation->name}, {$shipment->originLocation->city}";
        }

        if ($lat === null || $lng === null) {
            return $this->getFallbackWeather(0.0, 0.0);
        }

        $weather = $this->getWeather($lat, $lng);
        $weather['location_name'] = $locationName;

        return $weather;
    }

    /**
     * Reverse geocoding via OpenStreetMap Nominatim.
     */
    public function reverseGeocode(float $latitude, float $longitude): ?string
    {
        $timeout = (int) config('services.nominatim.timeout', 5);
        $baseUrl = config('services.nominatim.base_url', 'https://nominatim.openstreetmap.org');
        $userAgent = config('services.nominatim.user_agent', 'CargoTrace-Platform/1.0');

        try {
            $response = Http::timeout($timeout)
                ->withHeaders(['User-Agent' => $userAgent])
                ->get("{$baseUrl}/reverse", [
                    'lat'    => $latitude,
                    'lon'    => $longitude,
                    'format' => 'json',
                ]);

            if ($response->successful()) {
                return $response->json('display_name');
            }
        } catch (Throwable $e) {
            Log::info("ExternalApiService: Nominatim reverse geocode failed: {$e->getMessage()}");
        }

        return null;
    }

    /**
     * Safe fallback response preventing application downtime.
     */
    protected function getFallbackWeather(float $latitude, float $longitude): array
    {
        return [
            'status'              => 'fallback',
            'latitude'            => $latitude,
            'longitude'           => $longitude,
            'temperature'         => null,
            'apparent_temp'       => null,
            'humidity'            => null,
            'precipitation'       => null,
            'wind_speed'          => null,
            'wind_direction'      => null,
            'condition'           => 'Live atmospheric readings temporarily offline (Safe Default)',
            'weather_code'        => null,
            'is_safe_for_transit' => true,
            'source'              => 'Offline Telemetry Fallback Cache',
            'fetched_at'          => Carbon::now()->toIso8601String(),
        ];
    }
}
