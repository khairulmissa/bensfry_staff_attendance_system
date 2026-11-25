<?php

namespace App\Services;

class GeofenceService
{
    private const EARTH_RADIUS_METERS = 6371000;

    /**
     * Kira jarak (meter) dari lokasi yang diberi ke restoran.
     */
    public function distanceFromRestaurant(float $latitude, float $longitude): float
    {
        return $this->distanceInMeters(
            $latitude,
            $longitude,
            config('attendance.restaurant_latitude'),
            config('attendance.restaurant_longitude'),
        );
    }

    public function allowedRadius(): int
    {
        return config('attendance.allowed_radius_meters');
    }

    public function maxAccuracy(): int
    {
        return config('attendance.max_accuracy_meters');
    }

    public function isRestaurantConfigured(): bool
    {
        return config('attendance.restaurant_latitude') != 0
            || config('attendance.restaurant_longitude') != 0;
    }

    /**
     * Formula Haversine: jarak antara dua koordinat di permukaan Bumi.
     */
    private function distanceInMeters(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $latDelta = deg2rad($lat2 - $lat1);
        $lngDelta = deg2rad($lng2 - $lng1);

        $a = sin($latDelta / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($lngDelta / 2) ** 2;

        return self::EARTH_RADIUS_METERS * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}