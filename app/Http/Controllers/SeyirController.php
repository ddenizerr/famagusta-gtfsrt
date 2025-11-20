<?php

namespace App\Http\Controllers;

use App\Services\Seyir\SeyirClient;

class SeyirController extends Controller
{
    public function test()
    {
        $data = app(SeyirClient::class)->getActualLocations();
        return response()->json($data);
    }
}
