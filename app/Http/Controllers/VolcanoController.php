<?php

namespace App\Http\Controllers;

use App\Models\Volcano;
use Illuminate\Http\Request;

class VolcanoController extends Controller
{
    /**
     * Menampilkan semua data gunung.
     */
    public function index()
    {
        // Mengambil data gunung beserta relasi lokasinya dan waktu update
        // Sesuai Class Diagram atribut: volcano_name, status, radius, dll 
        $volcanoes = Volcano::with(['location', 'timestampData'])->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Data gunung berhasil diambil',
            'data' => $volcanoes
        ], 200);
    }

    /**
     * Mencari gunung berdasarkan nama.
     * Sesuai method searchVolcano(name) di Class Diagram[cite: 1231].
     */
    public function search(Request $request)
    {
        $name = $request->query('name');

        if (!$name) {
            return response()->json(['message' => 'Parameter nama diperlukan'], 400);
        }

        // Logic pencarian "LIKE" untuk search bar
        $volcanoes = Volcano::with(['location', 'timestampData'])
            ->where('volcano_name', 'LIKE', "%{$name}%")
            ->get();


        if ($volcanoes->isEmpty()) {
            // Sesuai Alternate Flow b) "Data gunung tidak ditemukan" [cite: 1658]
            return response()->json([
                'status' => 'error',
                'message' => 'Data gunung tidak tersedia'
            ], 404);
        }


        return response()->json([
            'status' => 'success',
            'data' => $volcanoes
        ]);
    }

    /**
     * Menampilkan detail satu gunung (termasuk radius bahaya).
     */
    public function show($id)
    {
        $volcano = Volcano::with(['location', 'timestampData'])->find($id);

        if (!$volcano) {
            return response()->json(['message' => 'Gunung tidak ditemukan'], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $volcano
        ]);
    }

    /**
     * CRUD: Menyimpan data gunung baru (Untuk Admin atau Sistem BMKG).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'volcano_name' => 'required|string',
            'locationId' => 'required|integer|exists:Location,locationId',
            'alert_level' => 'required|integer',
            'current_status' => 'required|string',
            'radius' => 'required|numeric',
            'timestampId' => 'required|integer'
        ]);

        $volcano = Volcano::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Data gunung berhasil ditambahkan',
            'data' => $volcano
        ], 201);
    }

    /**
     * CRUD: Update data gunung.
     */
    public function update(Request $request, $id)
    {
        $volcano = Volcano::find($id);

        if (!$volcano) {
            return response()->json(['message' => 'Gunung tidak ditemukan'], 404);
        }

        $volcano->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Data gunung berhasil diperbarui',
            'data' => $volcano
        ]);
    }

    /**
     * CRUD: Hapus data gunung.
     */
    public function destroy($id)
    {
        $volcano = Volcano::find($id);
        
        if (!$volcano) {
            return response()->json(['message' => 'Gunung tidak ditemukan'], 404);
        }

        $volcano->delete();

        return response()->json(['message' => 'Data gunung berhasil dihapus']);
    }
}