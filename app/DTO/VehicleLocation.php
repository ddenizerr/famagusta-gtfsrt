<?php

namespace App\DTO;

use DateTimeImmutable;

class VehicleLocation
{

    public function __construct(
        public string            $vehicleId,
        public string            $plateNumber,
        public float             $latitude,
        public float             $longitude,
        public float             $angle,
        public float             $speedMetersPerSecond, //speed in m/s since google GTFS uses m/s
        public DateTimeImmutable $timestamp,
        public bool              $isGpsActive,
        public bool              $isVehicleRunning
    )
    {
    }
}
