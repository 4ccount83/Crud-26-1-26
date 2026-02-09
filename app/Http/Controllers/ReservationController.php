<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
{
    $reservations = Reservation::withCount('reservationists')
        ->orderBy('reservation_name')      // group same reservation names
        ->orderBy('hour_of_reservation')   // group same time slots
        ->paginate(10);

    return view('admin.reservations.index', compact('reservations'));
}

    public function create()
    {
        return view('admin.reservations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reservation_name' => 'required|string|max:255',
            'hour_of_reservation' => 'required|string|max:255',
        ]);

        Reservation::create($validated);

        return redirect()->route('reservations.index')->with('success', 'Reservation created successfully.');
    }

    public function edit(Reservation $reservation)
    {
        return view('admin.reservations.edit', compact('reservation'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'reservation_name' => 'required|string|max:255',
            'hour_of_reservation' => 'required|string|max:255',
        ]);

        $reservation->update($validated);

        return redirect()->route('reservations.index')->with('success', 'Reservation updated successfully.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return redirect()->route('reservations.index')->with('success', 'Reservation deleted successfully.');
    }
}