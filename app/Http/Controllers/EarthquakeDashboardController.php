<?php

namespace App\Http\Controllers;

use App\Models\Earthquake;
use App\Models\Location;
use App\Models\Timestamp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EarthquakeDashboardController extends Controller
{
    /**
     * Tampilkan dashboard dengan daftar data gempa.
     */
    public function index()
    {
        // Ambil semua data gempa beserta relasi lokasi dan waktu
        $earthquakes = Earthquake::with(['location', 'timestamp'])
                             ->orderBy('earthquakeId', 'desc')
                             ->get();

        // Ambil data Location dan Timestamp untuk dropdown pada form
        $locations = Location::all();
        $timestamps = Timestamp::all();

        return view('earthquake_dashboard', compact('earthquakes', 'locations', 'timestamps'));
    }

    /**
     * Simpan data Earthquake baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'earthquakeId' => 'required|unique:earthquake,earthquakeId',
            'locationId' => 'required|exists:location,locationId',
            'timestampId' => 'required|exists:timestamp,timestampId',
            'depth' => 'required|integer|min:0',
            'tsunami_potential' => 'required|boolean',
            'magnitude' => 'required|numeric|min:0',
            'affected_distance' => 'required|numeric|min:0',
        ]);

        try {
            // Perlu memastikan bahwa model Earthquake memiliki properti $fillable
            // yang mencakup semua kolom di atas (kecuali earthquakeId jika auto-increment,
            // tetapi di sini terlihat diisi manual dan div-alidasi 'unique').
            Earthquake::create($request->all());
            return redirect()->route('earthquake.dashboard')->with('success', 'Data Gempa Bumi berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->route('earthquake.dashboard')->with('error', 'Gagal menambahkan data: ' . $e->getMessage());
        }
    }

    /**
     * Perbarui data Earthquake.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'locationId' => 'required|exists:location,locationId',
            'timestampId' => 'required|exists:timestamp,timestampId',
            'depth' => 'required|integer|min:0',
            'tsunami_potential' => 'required|boolean',
            'magnitude' => 'required|numeric|min:0',
            'affected_distance' => 'required|numeric|min:0',
        ]);
        
        // Menggunakan find() jika $id adalah primary key, atau where().
        // Karena kodenya menggunakan where('earthquakeId', $id), ini sudah benar.
        $earthquake = Earthquake::where('earthquakeId', $id)->firstOrFail();

        try {
            $earthquake->update($request->all());
            return redirect()->route('earthquake.dashboard')->with('success', 'Data Gempa Bumi berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('earthquake.dashboard')->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Hapus data Earthquake.
     */
    // **PERBAIKAN: Menghapus public yang berlebihan**
    public function destroy($id) 
    {
        $earthquake = Earthquake::where('earthquakeId', $id)->firstOrFail();
        
        try {
            $earthquake->delete();
            return redirect()->route('earthquake.dashboard')->with('success', 'Data Gempa Bumi berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('earthquake.dashboard')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}