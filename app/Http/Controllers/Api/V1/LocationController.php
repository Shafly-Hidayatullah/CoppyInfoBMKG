<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Http\Resources\LocationResource;
// 1. IMPORT REQUESTS BARU
use App\Http\Requests\Api\V1\StoreLocationRequest;
use App\Http\Requests\Api\V1\UpdateLocationRequest;

class LocationController extends Controller
{
    public function index()
    {
        return LocationResource::collection(Location::all());
    }

    public function store(StoreLocationRequest $request) // 2. Ganti Request
    {
        // 3. Hapus semua Validator, validasi sudah OTOMATIS
        $location = Location::create($request->validated());
        return response()->json(new LocationResource($location), 201);
    }

    public function show(Location $location)
    {
        return new LocationResource($location);
    }

    public function update(UpdateLocationRequest $request, Location $location) // 4. Ganti Request
    {
        // 5. Hapus semua Validator
        $location->update($request->validated());
        return new LocationResource($location);
    }

    public function destroy(Location $location)
    {
        $location->delete();
        return response()->json(null, 204);
    }
}