<?php

namespace App\Http\Controllers;

use App\Models\AirQuality;
use App\Models\Location;
use App\Models\Timestamp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Untuk operasi transaksi

class AirQualityDashboardController extends Controller
{
    /**
     * Tampilkan dashboard dengan daftar data kualitas udara.
     */
    public function index()
    {
        // Ambil semua data kualitas udara beserta relasi lokasi dan waktu
        $airQualities = AirQuality::with(['location', 'timestamp'])
                            ->orderBy('air_qualityId', 'desc')
                            ->get();

        // Ambil data Location dan Timestamp untuk dropdown pada form
        $locations = Location::all();
        $timestamps = Timestamp::all();

        return view('air_quality_dashboard', compact('airQualities', 'locations', 'timestamps'));
    }

    /**
     * Simpan data Air Quality baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'air_qualityId' => 'required|unique:air_quality,air_qualityId',
            'locationId' => 'required|exists:locations,locationId',
            'timestampId' => 'required|exists:timestamps,timestampId',
            'pm25_value' => 'required|numeric|min:0',
        ]);

        try {
            AirQuality::create($request->all());
            return redirect()->route('air-quality.dashboard')->with('success', 'Data Kualitas Udara berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->route('air-quality.dashboard')->with('error', 'Gagal menambahkan data: ' . $e->getMessage());
        }
    }

    /**
     * Perbarui data Air Quality.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'locationId' => 'required|exists:locations,locationId',
            'timestampId' => 'required|exists:timestamps,timestampId',
            'pm25_value' => 'required|numeric|min:0',
        ]);
        
        $airQuality = AirQuality::where('air_qualityId', $id)->firstOrFail();

        try {
            $airQuality->update($request->all());
            return redirect()->route('air-quality.dashboard')->with('success', 'Data Kualitas Udara berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('air-quality.dashboard')->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Hapus data Air Quality.
     */
    public function destroy($id)
    {
        $airQuality = AirQuality::where('air_qualityId', $id)->firstOrFail();
        
        try {
            $airQuality->delete();
            return redirect()->route('air-quality.dashboard')->with('success', 'Data Kualitas Udara berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('air-quality.dashboard')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}