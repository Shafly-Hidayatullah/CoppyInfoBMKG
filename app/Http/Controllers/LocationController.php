<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Menampilkan daftar lokasi untuk dipilih manual.
     */
    public function index()
    {
        $locations = Location::all();
        return response()->json(['data' => $locations]);
    }

    /**
     * Mencari lokasi berdasarkan nama kota atau kecamatan.
     */
    public function search(Request $request)
    {
        $query = $request->query('q');

        $locations = Location::where('city', 'LIKE', "%{$query}%")
            ->orWhere('district', 'LIKE', "%{$query}%")
            ->orWhere('province', 'LIKE', "%{$query}%")
            ->get();

        return response()->json(['data' => $locations]);
    }

    /**
     * Mendapatkan detail lokasi berdasarkan ID.
     */
    public function show($id)
    {
        $location = Location::find($id);
        
        if (!$location) {
            return response()->json(['message' => 'Lokasi tidak ditemukan'], 404);
        }

        return response()->json(['data' => $location]);
    }

    /**
     * CRUD: Tambah Lokasi Baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'province' => 'required|string',
            'city' => 'required|string',
            'district' => 'required|string',
            'latitude' => 'required|string', // Varchar(50) di DB
            'longitude' => 'required|string',
        ]);

        $location = Location::create($validated);

        return response()->json(['data' => $location], 201);
    }

    /**
     * CRUD: Update Lokasi.
     */
    public function update(Request $request, $id)
    {
        $location = Location::find($id);
        if (!$location) {
            return response()->json(['message' => 'Lokasi tidak ditemukan'], 404);
        }
        $location->update($request->all());
        return response()->json(['data' => $location]);
    }

    
    /**
     * CRUD: Hapus Lokasi.
     */
    public function destroy($id)
    {
        $location = Location::find($id);
        if ($location) {
            $location->delete();
            return response()->json(['message' => 'Lokasi dihapus']);
        }
        return response()->json(['message' => 'Lokasi tidak ditemukan'], 404);
    }
}