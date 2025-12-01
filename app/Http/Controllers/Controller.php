<?php

namespace App\Http\Controllers;

use App\Models\Location;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

//abstract class Controller
class LocationController extends Controller
{
 //
}
    /**
     * Kembalikan daftar lokasi (province/city/district) yang dapat dipilih user.
     * Mendukung query ?q=nama untuk pencarian.
     */
    public function index(Request $request): JsonResponse
    {
        $cacheKey = 'location.list';
        $locations = Cache::remember($cacheKey, now()->addHours(6), function () {
            $api = env('BMKG_LOCATION_API', null);
            if ($api) {
                try {
                    $res = Http::timeout(10)->get($api);
                    if ($res->successful()) {
                        return $res->json();
                    }
                } catch (\Throwable $e) {
                    Log::error('Location API error: '.$e->getMessage());
                }
            }
            // fallback kosong
            return [];
        });

        $q = trim($request->query('q', ''));
        if ($q !== '') {
            $qLower = mb_strtolower($q);
            $locations = array_values(array_filter($locations, function ($loc) use ($qLower) {
                $hay = implode(' ', array_filter([
                    $loc['province'] ?? '',
                    $loc['city'] ?? '',
                    $loc['district'] ?? '',
                ]));
                return mb_strpos(mb_strtolower($hay), $qLower) !== false;
            }));
        }

        return response()->json(['status'=>'ok','count'=>count($locations),'data'=>$locations]);
    }

    /**
     * Kembalikan detail lokasi, termasuk koordinat lat/lon.
     * route: GET /api/location/{id}
     */
    public function show($id): JsonResponse
    {
        $locations = Cache::get('location.list', null);
        if ($locations === null) {
            $locations = $this->fetchAllLocations();
        }

        // cari by id or by city/province name
        foreach ($locations as $loc) {
            if ((isset($loc['locationId']) && (string)$loc['locationId'] === (string)$id)
                || (isset($loc['city']) && strcasecmp($loc['city'], (string)$id) === 0)
            ) {
                return response()->json(['status'=>'ok','data'=>$loc]);
            }
        }

        return response()->json(['status'=>'not_found','message'=>'Location not found'], 404);
    }

    /**
     * Map coordinate conversion helper (contoh sederhana).
     * route: GET /api/location/coords?lat=...&lon=...
     *
     * Di desain sesuai CDR: method mapCoordinateToRegion
     */
    public function mapCoordinateToRegion(Request $request): JsonResponse
    {
        $lat = $request->query('lat');
        $lon = $request->query('lon');

        if ($lat === null || $lon === null) {
            return response()->json(['status'=>'bad_request','message'=>'lat and lon required'], 400);
        }

        // Jika Anda punya API geocoding, panggil di sini. Untuk sekarang, lakukan pencarian radius sederhana.
        $locations = Cache::get('location.list', null);
        if ($locations === null) {
            $locations = $this->fetchAllLocations();
        }

        // cari lokasi terdekat berdasarkan euclidean sederhana (cukup untuk demo)
        $best = null;
        $bestDist = null;
        foreach ($locations as $loc) {
            if (!isset($loc['latitude']) || !isset($loc['longitude'])) continue;
            $dLat = floatval($lat) - floatval($loc['latitude']);
            $dLon = floatval($lon) - floatval($loc['longitude']);
            $dist = $dLat*$dLat + $dLon*$dLon;
            if ($best === null || $dist < $bestDist) {
                $best = $loc;
                $bestDist = $dist;
            }
        }

        if ($best === null) {
            return response()->json(['status'=>'not_found','message'=>'No region matched']);
        }

        return response()->json(['status'=>'ok','data'=>$best]);
    }

    /**
     * Helper: fetch locations from BMKG_LOCATION_API
     */
    protected function fetchAllLocations(): array
    {
        $api = env('BMKG_LOCATION_API', null);
        if ($api) {
            try {
                $res = Http::timeout(10)->get($api);
                if ($res->successful()) {
                    return $res->json();
                }
            } catch (\Throwable $e) {
                Log::error('Location API error: '.$e->getMessage());
            }
        }
        return [];
    }
}

