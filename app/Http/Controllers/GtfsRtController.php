<?php

namespace App\Http\Controllers;

use App\Services\GTFS\VehiclePositionBuilder;
use App\Services\Seyir\SeyirClient;
use App\Services\Seyir\SeyirLocationNormalizer;
use Exception;
use Illuminate\Http\JsonResponse;

class GtfsRtController extends Controller
{

    public function __construct(
        private readonly SeyirClient             $seyirClient,
        private readonly SeyirLocationNormalizer $normalizer,
        private readonly VehiclePositionBuilder  $builder,
    )
    {
    }

    /**
     * @return JsonResponse
     * @throws Exception
     */
    public function __invoke(): JsonResponse
    {
        $rawRows = $this->seyirClient->getActualLocations();

        $locations = array_map(fn(array $row) => $this->normalizer->normalize($row), $rawRows);

        $gtfsFeed = $this->builder->build($locations);

        return response()->json($gtfsFeed);
    }


}
