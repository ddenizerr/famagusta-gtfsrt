<?php

use App\Http\Controllers\GtfsRtController;
use App\Services\Seyir\SeyirClient;
use App\Services\Seyir\SeyirLocationNormalizer;
use Illuminate\Support\Facades\Route;


Route::get('/seyir/locations', function (SeyirClient $client) {
    return response()->json($client->getActualLocations());
});

Route::get('/gtfs-rt', GtfsRtController::class);

