<?php
// 5026231175 ClimateController.php

namespace App\Http\Controllers;

use App\Models\Climate;
use App\Models\Location;
use Illuminate\Http\Request;

class ClimateController extends Controller
{
    /**
     * Menampilkan daftar data iklim (READ).
     * Implementasi dari: getClimateData()
     */
    public function index()
    {
        $climates = Climate::with('location')->paginate(10);
        return view('climate.index', compact('climates'));
    }

    /**
     * Menampilkan form tambah data (CREATE).
     */
    public function create()
    {
        $locations = Location::all();
        return view('climate.create', compact('locations'));
    }

    /**
     * Menyimpan data iklim baru (STORE).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'locationId' => 'required|exists:locations,locationId',
            'rainfall_amount' => 'required|numeric',
            'rainy_days' => 'required|integer',
            'record_date' => 'required|date',
        ]);

        Climate::create($validated);

        return redirect()->route('climate.index')->with('success', 'Data Iklim berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail data iklim.
     */
    public function show(Climate $climate)
    {
        return view('climate.show', compact('climate'));
    }

    /**
     * Menampilkan form edit (EDIT).
     */
    public function edit(Climate $climate)
    {
        $locations = Location::all();
        return view('climate.edit', compact('climate', 'locations'));
    }

    /**
     * Memperbarui data iklim (UPDATE).
     */
    public function update(Request $request, Climate $climate)
    {
        $validated = $request->validate([
            'locationId' => 'required|exists:locations,locationId',
            'rainfall_amount' => 'required|numeric',
            'rainy_days' => 'required|integer',
            'record_date' => 'required|date',
        ]);

        $climate->update($validated);

        return redirect()->route('climate.index')->with('success', 'Data Iklim berhasil diperbarui.');
    }

    /**
     * Menghapus data iklim (DELETE).
     */
    public function destroy(Climate $climate)
    {
        $climate->delete();
        return redirect()->route('climate.index')->with('success', 'Data Iklim berhasil dihapus.');
    }

    /**
     * Method Custom: Menyaring data iklim berdasarkan rentang waktu.
     * Implementasi dari: filterClimateByDateRange(start, end)
     */
    public function filterByDate(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $climates = Climate::whereBetween('record_date', [
            $request->start_date,
            $request->end_date
        ])->get();

        return view('climate.index', compact('climates'));
    }
}
