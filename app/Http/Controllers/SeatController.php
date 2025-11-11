<?php

namespace App\Http\Controllers;

use App\Models\Seat;

class SeatController extends Controller
{
    public function available($bus_id)
    {
        $seats = Seat::where('bus_id', $bus_id)
            ->where('is_available', true)
            ->get();

        return response()->json($seats);
    }
}
