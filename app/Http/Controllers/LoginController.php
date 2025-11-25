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
        session(['selected_location' => $request->input('location_id')]);
        return redirect()->route('home');
    }
}
