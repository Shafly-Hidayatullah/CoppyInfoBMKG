<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function loginform()
    {
        $locations = Location::all();
        return view('login', compact('locations'));
    }

    public function selectLocation(Request $request)
    {
        $request->validate([
            'location_id' => 'required|exists:Location,locationId',
        ]);

        $location = Location::where('locationId', $request->location_id)->first();

        // Simpan koordinat user di session
        session([
            'selected_location' => $location->locationId,
            'user_lat' => $location->latitude,
            'user_lon' => $location->longitude,
        ]);

        return redirect()->route('home');
    }

}
