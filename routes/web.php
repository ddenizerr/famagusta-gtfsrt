<?php

use App\Services\Seyir\SeyirClient;
use Illuminate\Support\Facades\Route;


Route::get('/test-seyir', function () {
    $client = app(SeyirClient::class);

    try {
        $data = $client->getActualLocations();
        return response()->json($data);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ], 500);
    }
});
