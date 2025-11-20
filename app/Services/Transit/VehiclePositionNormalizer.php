<?php

namespace App\Services\Transit;

use App\DTO\NormalizedVehicle;

class VehiclePositionNormalizer
{

    public function normalize(array $row): NormalizedVehicle
    {

        $deviceId = $row['device_id'] ?? null;
        $lat = $row['latitude'] ?? null;
        $lng = $row['longitude'] ?? null;
        $speed = $row['speed'] ?? 0;
        $angle = $row['angle'] ?? 0;
        $dataTime = $row['data_time'] ?? null;
        $plate = $row['vehicle'] ?? null;

        if ( $deviceId === null || $lat === null || $lng === null || $dataTime === null) {
            throw new \InvalidArgumentException("Missing required fields in vehicle position data");
        }

        // Convert to proper types
        $latFloat      = (float) $lat;
        $lngFloat      = (float) $lng;
        $speedFloat    = (float) $speed;
        $bearingInt    = (int) $angle;
        $timestampUnix = strtotime($dataTime); // GTFS-RT wants unix timestamp

        // For now, we don’t have GTFS mapping yet → pass nulls
        $gtfsVehicleId = null;
        $gtfsRouteId   = null;
        $gtfsTripId    = null;

        return new NormalizedVehicle(
            internal_vehicle_id: $deviceId,
            lat:                 $latFloat,
            lng:                 $lngFloat,
            speed:               $speedFloat,
            bearing:             $bearingInt,
            timestamp:           $timestampUnix,
            plate:               $plate,
            gtfs_vehicle_id:     $gtfsVehicleId,
            gtfs_route_id:       $gtfsRouteId,
            gtfs_trip_id:        $gtfsTripId,
        );

    }


    /**
     * Normalize a list of Seyir rows.
     *
     * @param  array  $rows  Array of Seyir rows
     * @return NormalizedVehicle[]
     */
    public function normalizeMany(array $rows): array
    {
        $result = [];

        foreach ($rows as $row) {
            try {
                $result[] = $this->normalize($row);
            } catch (\Throwable $e) {
                // optional: log & skip bad rows
                // \Log::warning('Failed to normalize Seyir row', ['error' => $e->getMessage(), 'row' => $row]);
                continue;
            }
        }

        return $result;
    }

}
