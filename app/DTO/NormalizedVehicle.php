<?php

namespace App\DTO;

class NormalizedVehicle
{

    public function __construct(
        public string  $internalVehicleId,
        public ?string $gtfsVehicleId,
        public ?string $gtfsRouteId,
        public ?string $gtfsTripId,
        public float   $latitude,
        public float   $longitude,
        public int     $bearing,
        public int     $timestamp,
        public ?string $plate = null,
        ?string $gtfs_vehicle_id = null,
        ?string $gtfs_route_id = null,
        ?string $gtfs_trip_id = null,
    )
    {
    }


}
