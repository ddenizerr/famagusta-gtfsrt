<?php

use App\Services\Seyir\SeyirClient;
use Illuminate\Support\Facades\Route;


Route::get('/seyir-test', function () {
    $data = app(SeyirClient::class)->getActualLocations();
    return response()->json($data);
});
