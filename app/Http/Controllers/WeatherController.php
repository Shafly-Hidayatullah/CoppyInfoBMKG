<?php
// 5026231175 WeatherController.php

namespace App\Http\Controllers;

use App\Models\Weather;
use App\Models\Location;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    /**
     * Menampilkan daftar cuaca.
     */
    public function index()
    {
        $weathers = Weather::with('location')->latest()->paginate(10);
        return view('weather.index', compact('weathers'));
    }

    public function create()
    {
        $locations = Location::all();
        return view('weather.create', compact('locations'));
    }

    /**
     * Implementasi Simpan Data.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'locationId' => 'required|exists:locations,locationId',
            'temperature' => 'required|numeric',
            'humidity' => 'required|numeric',
            'wind_speed' => 'required|numeric',
            'weather_condition' => 'required|string',
            'forecast_date' => 'required|date',
        ]);

        Weather::create($validated);

        return redirect()->route('weather.index')->with('success', 'Data Cuaca berhasil disimpan.');
    }

    /**
     * Menampilkan detail cuaca (READ).
     * Bisa digunakan untuk implementasi: getWeatherForecast(date)
     */
    public function show(Weather $weather)
    {
        return view('weather.show', compact('weather'));
    }

    public function edit(Weather $weather)
    {
        $locations = Location::all();
        return view('weather.edit', compact('weather', 'locations'));
    }

    public function update(Request $request, Weather $weather)
    {
        $validated = $request->validate([
            'locationId' => 'required|exists:locations,locationId',
            'temperature' => 'required|numeric',
            'humidity' => 'required|numeric',
            'wind_speed' => 'required|numeric',
            'weather_condition' => 'required|string',
            'forecast_date' => 'required|date',
        ]);

        $weather->update($validated);

        return redirect()->route('weather.index')->with('success', 'Data Cuaca berhasil diupdate.');
    }

    public function destroy(Weather $weather)
    {
        $weather->delete();
        return redirect()->route('weather.index')->with('success', 'Data Cuaca dihapus.');
    }

    /**
     * Method Custom: Mengambil informasi cuaca berdasarkan lokasi.
     * Implementasi dari: getWeatherByLocation(locationId)
     */
    public function getByLocation($locationId)
    {
        $weathers = Weather::where('locationId', $locationId)
                           ->orderBy('forecast_date', 'desc')
                           ->get();

        return view('weather.location_result', compact('weathers'));
    }
}
