<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        // Ambil semua jadwal beserta relasinya (bus dan rute)
        $query = Schedule::with(['bus.company', 'route']);

        // Search filter
        if ($request->filled('origin')) {
            $query->whereHas('route', function($q) use ($request) {
                $q->where('origin', 'like', '%' . $request->origin . '%');
            });
        }

        if ($request->filled('destination')) {
            $query->whereHas('route', function($q) use ($request) {
                $q->where('destination', 'like', '%' . $request->destination . '%');
            });
        }

        $schedules = $query->get();

        return view('schedules.index', compact('schedules'));
    }

    public function show($id)
    {
        // Detail satu jadwal dan relasi kursi
        $schedule = Schedule::with(['bus.seats', 'route'])->findOrFail($id);

        return view('schedules.show', compact('schedule'));
    }
}
