<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AirQuality;
use App\Http\Resources\AirQualityResource;
use App\Http\Requests\Api\V1\StoreAirQualityRequest;
use App\Http\Requests\Api\V1\UpdateAirQualityRequest;

class AirQualityController extends Controller
{
    public function index()
    {
        return AirQualityResource::collection(AirQuality::with(['location', 'timestamp'])->get());
    }

    public function store(StoreAirQualityRequest $request)
    {
        $airQuality = AirQuality::create($request->validated());
        return response()->json(new AirQualityResource($airQuality), 201);
    }

    public function show(AirQuality $airQuality)
    {
        return new AirQualityResource($airQuality->load(['location', 'timestamp']));
    }

    public function update(UpdateAirQualityRequest $request, AirQuality $airQuality)
    {
        $airQuality->update($request->validated());
        return new AirQualityResource($airQuality);
    }

    public function destroy(AirQuality $airQuality)
    {
        $airQuality->delete();
        return response()->json(null, 204);
    }
}