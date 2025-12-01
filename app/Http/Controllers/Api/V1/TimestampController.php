<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Timestamp;
use App\Http\Resources\TimestampResource;
use App\Http\Requests\Api\V1\StoreTimestampRequest;
use App\Http\Requests\Api\V1\UpdateTimestampRequest;

class TimestampController extends Controller
{
    public function index()
    {
        return TimestampResource::collection(Timestamp::all());
    }

    public function store(StoreTimestampRequest $request)
    {
        $timestamp = Timestamp::create($request->validated());
        return response()->json(new TimestampResource($timestamp), 201);
    }

    public function show(Timestamp $timestamp)
    {
        return new TimestampResource($timestamp);
    }

    public function update(UpdateTimestampRequest $request, Timestamp $timestamp)
    {
        $timestamp->update($request->validated());
        return new TimestampResource($timestamp);
    }

    public function destroy(Timestamp $timestamp)
    {
        $timestamp->delete();
        return response()->json(null, 204);
    }
}