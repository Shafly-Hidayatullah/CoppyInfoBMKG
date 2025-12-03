<?php

namespace App\Http\Controllers;

use App\Models\Volcano;
use App\Models\Location;
use Illuminate\Http\Request;


class GunungController extends Controller
{
    public function viewGunung()
    {
        $volcanoes = Volcano::with(['location', 'timestamp'])->get();

        return view('gunung', compact('volcanoes'));
    }
}
