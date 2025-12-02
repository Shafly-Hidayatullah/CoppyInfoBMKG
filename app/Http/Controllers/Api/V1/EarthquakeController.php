<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Earthquake;
use App\Http\Resources\EarthquakeResource;
use App\Http\Requests\Api\V1\StoreEarthquakeRequest;
use App\Http\Requests\Api\V1\UpdateEarthquakeRequest;

class EarthquakeController extends Controller
{
    public function index()
    {
        $earthquakes = Earthquake::with(['location', 'timestamp'])->get();
        return EarthquakeResource::collection($earthquakes);
    }

    public function store(StoreEarthquakeRequest $request)
    {
        $earthquake = Earthquake::create($request->validated());
        return response()->json(new EarthquakeResource($earthquake), 201);
    }

    public function show(Earthquake $earthquake)
    {
        $earthquake->load(['location', 'timestamp']);
        return new EarthquakeResource($earthquake);
    }

    public function update(UpdateEarthquakeRequest $request, Earthquake $earthquake)
    {
        $earthquake->update($request->validated());
        return new EarthquakeResource($earthquake);
    }

    public function destroy(Earthquake $earthquake)
    {
        $earthquake->delete();
        return response()->json(null, 204);
    }
}