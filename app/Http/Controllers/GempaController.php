<?php

namespace App\Http\Controllers;

use App\Models\Earthquake;
use App\Models\Location;
use App\Models\Timestamp;
use Illuminate\Http\Request;

class GempaController extends Controller
{
    /**
     * Get earthquake detail with location data
     * Usage: 
     *   - /gempa-bumi/1 (fetch earthquake with ID 1)
     *   - /gempa-bumi (fetch latest earthquake)
     */
    private function haversine($lat1, $lon1, $lat2, $lon2)
    {
        $R = 6371; // km
        $lat1 = deg2rad($lat1);
        $lon1 = deg2rad($lon1);
        $lat2 = deg2rad($lat2);
        $lon2 = deg2rad($lon2);

        $dlat = $lat2 - $lat1;
        $dlon = $lon2 - $lon1;

        $a = sin($dlat/2)**2 +
            cos($lat1) * cos($lat2) *
            sin($dlon/2)**2;

        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return round($R * $c, 2);
    }

    public function getGempaDetail($id = null)
    {
        // Get specific earthquake by ID or latest if no ID provided
        if ($id) {
            $earthquake = Earthquake::with('location', 'timestamp')->find($id);
        } else {
            $earthquake = Earthquake::with('location', 'timestamp')->first('earthquakeId')->first();
        }

        $userLat = session('user_lat');
        $userLon = session('user_lon');

        // If earthquake not found, get default location
        $locations = Location::where('locationId', $earthquake->locationId)
            ->select('latitude', 'longitude')->get();
        
        $timestamp = Timestamp::where('timestampId', $earthquake->timestampId)
            ->select('hour', 'minute')->first();

        $distance_km = $this->haversine(
            session('user_lat'),
            session('user_lon'),
            $earthquake->location->latitude,
            $earthquake->location->longitude
        );

        return view('gempa-detail', compact('earthquake', 'locations', 'timestamp', 'distance_km'));
    }

    public function getGempaHistory()
    {
        $userLat = session('user_lat');
        $userLon = session('user_lon');

        // Ambil semua gempa dengan relasi
        $earthquakes = Earthquake::with(['location', 'timestamp'])
            ->orderBy('earthquakeId', 'asc')
            ->get();
        
        foreach ($earthquakes as $eq) {
            $eq->distance_km = $this->haversine(
                $userLat,
                $userLon,
                $eq->location->latitude,
                $eq->location->longitude
            );
        }        

        return view('gempa-history', compact('earthquakes'));
    }

    public function getGempaHome()
    {
        // Get specific earthquake by ID or latest if no ID provided
        $earthquake = Earthquake::with('location', 'timestamp')->first('earthquakeId')->first();

        $locations = Location::where('locationId', $earthquake->locationId)
            ->select('latitude', 'longitude')->get();
        
        $timestamp = Timestamp::where('timestampId', $earthquake->timestampId)
            ->select('hour', 'minute')->first();

        return view('home', compact('earthquake', 'locations', 'timestamp'));
    }
}