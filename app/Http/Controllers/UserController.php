<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Menampilkan semua data user.
     */
    public function index(): JsonResponse
    {
        $users = User::with('location')->get();
        return response()->json($users);
    }

    /**
     * Menyimpan data user baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'locationId' => 'nullable|exists:locations,id',
        ]);

        $validatedData['password'] = Hash::make($validatedData['password']);
        $user = User::create($validatedData);
        
        return response()->json($user, 201);
    }

    /**
     * Menampilkan satu data user.
     */
    public function show(User $user): JsonResponse
    {
        $user->load('location');
        return response()->json($user);
    }

    /**
     * Mengupdate data user.
     */
    public function update(Request $request, User $user): JsonResponse
    {
        $validatedData = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'sometimes|string|min:8',
            'locationId' => 'nullable|exists:locations,id',
        ]);

        if (isset($validatedData['password'])) {
            $validatedData['password'] = Hash::make($validatedData['password']);
        }

        $user->update($validatedData);
        return response()->json($user);
    }

    /**
     * Menghapus data user.
     */
    public function destroy(User $user): JsonResponse
    {
        $user->delete();
        return response()->json(null, 204);
    }

    /**
     * Update lokasi user
     */
    public function updateLocation(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'locationId' => 'required|exists:locations,id',
        ]);

        $user->updateLocation($request->locationId);
        return response()->json($user);
    }
}