<?php

namespace App\Services\Seyir;

use App\DTO\VehicleLocation;
use DateTimeImmutable;
use Exception;

class SeyirLocationNormalizer
{

    /**
     * @throws Exception
     */
    public function normalize(array $row) : VehicleLocation
    {

        // speed conversion since Seyir is in km/h and GTFS uses m/s
        $speedKmh = $row['speed'];
        $speedMs = $speedKmh * 1000 / 3600;

        return new VehicleLocation(
            vehicleId:           (string) $row['device_id'],
            plateNumber:         (string) $row['vehicle'],
            latitude:            (float) $row['latitude'],
            longitude:           (float) $row['longitude'],
            angle:               (float) $row['angle'],
            speedMetersPerSecond: $speedMs,
            timestamp:           new DateTimeImmutable($row['data_time']),
            isGpsActive:         (bool) $row['is_gps_active'],
            isVehicleRunning:    (bool) $row['is_vehicle_running'],
        );

    }

}
