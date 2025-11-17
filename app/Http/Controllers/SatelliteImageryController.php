<?php

namespace App\Http\Controllers;

use App\Models\SatelliteImagery;
use App\Models\Location;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SatelliteImageryController extends Controller
{
    /**
     * Menampilkan daftar citra satelit.
     * Implementasi: getSatelliteImagery()
     */
    public function index()
    {
        $imageries = SatelliteImagery::with('location')
                        ->orderBy('recorded_at', 'desc')
                        ->paginate(10);
        return view('satellite.index', compact('imageries'));
    }

    public function create()
    {
        $locations = Location::all();
        return view('satellite.create', compact('locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'locationId' => 'required|exists:locations,locationId',
            'temperature_surface' => 'required|numeric',
            'recorded_at' => 'required|date',
        ]);

        SatelliteImagery::create($validated);

        return redirect()->route('satellite.index')->with('success', 'Data Citra Satelit berhasil disimpan.');
    }

    public function show(SatelliteImagery $satellite)
    {
        return view('satellite.show', compact('satellite'));
    }

    public function edit(SatelliteImagery $satellite)
    {
        $locations = Location::all();
        return view('satellite.edit', compact('satellite', 'locations'));
    }

    public function update(Request $request, SatelliteImagery $satellite)
    {
        $validated = $request->validate([
            'locationId' => 'required|exists:locations,locationId',
            'temperature_surface' => 'required|numeric',
            'recorded_at' => 'required|date',
        ]);

        $satellite->update($validated);

        return redirect()->route('satellite.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(SatelliteImagery $satellite)
    {
        $satellite->delete();
        return redirect()->route('satellite.index')->with('success', 'Data dihapus.');
    }

    /**
     * Filter berdasarkan interval waktu (3 jam, 6 jam, 12 jam).
     * Implementasi dari: filterByTimeInterval(interval)
     */
    public function filterByInterval(Request $request)
    {
        $hours = $request->input('hours', 3); // Default 3 jam jika tidak dipilih

        // Ambil data dari X jam terakhir sampai sekarang
        $startTime = Carbon::now()->subHours($hours);

        $imageries = SatelliteImagery::with('location')
                        ->where('recorded_at', '>=', $startTime)
                        ->orderBy('recorded_at', 'desc')
                        ->get();

        return view('satellite.index', compact('imageries'));
    }
}
