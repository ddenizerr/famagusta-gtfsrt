<?php

namespace App\Services\GTFS;

use App\DTO\VehicleLocation;
use Exception;

class VehiclePositionBuilder
{

    /**
     * @param VehicleLocation[] $locations
     * @return array
     * @throws Exception
     */
    public function build(array $locations): array
    {
        $header = [
            'gtfsRealTimeVersion' => '2.0',
            'timestamp' => time(),
        ];

        $entities = [];

        foreach ($locations as $location) {

            if (!$location->isGpsActive) {
                continue;
            }

            $entities[] = [
                'id' => $location->vehicleId,
                'vehicle' => [
                    'vehicle' => [
                        'id' => $location->vehicleId,
                        'label' => $location->plateNumber,
                    ],

                    'position' => [
                        'latitude' => $location->latitude,
                        'longitude' => $location->longitude,
                        'bearing' => $location->angle,
                        'speed' => $location->speedMetersPerSecond,
                    ],
                    'timestamp' => $location->timestamp->getTimestamp(),
                ],
            ];
        }

        return [
            'header' => $header,
            'entity' => $entities,
        ];
    }

}
