<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Resources\UserResource;
use App\Http\Requests\Api\V1\StoreUserRequest;
use App\Http\Requests\Api\V1\UpdateUserRequest;

class UserController extends Controller
{
    public function index()
    {
        return UserResource::collection(User::with(['location', 'timestamp'])->get());
    }

    public function store(StoreUserRequest $request)
    {
        $user = User::create($request->validated());
        return response()->json(new UserResource($user), 201);
    }

    public function show(User $user)
    {
        return new UserResource($user->load(['location', 'timestamp']));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $user->update($request->validated());
        return new UserResource($user);
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(null, 204);
    }
}