<?php

namespace App\Http\Controllers;

use App\Models\Reservationist;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;

class ReservationistController extends Controller
{
    public function index()
{
    $reservationists = Reservationist::with(['user', 'reservation'])
        ->orderBy('user_id')          // group same member together
        ->orderBy('reservation_id')   // optional: stable internal order
        ->paginate(10);

    return view('admin.reservationists.index', compact('reservationists'));
}
    public function create()
    {
        // Only get users with 'member' role
        $members = User::where('role', 'member')->get();
        $reservations = Reservation::all();
        
        return view('admin.reservationists.create', compact('members', 'reservations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'reservation_id' => 'required|exists:reservations,id',
        ]);

        // Check if user has member role
        $user = User::findOrFail($validated['user_id']);
        if ($user->role !== 'member') {
            return back()->withErrors(['user_id' => 'Only members can make reservations.']);
        }

        Reservationist::create($validated);

        return redirect()->route('reservationists.index')
            ->with('success', 'Reservationist created successfully.');
    }

    public function edit(Reservationist $reservationist)
    {
        $members = User::where('role', 'member')->get();
        $reservations = Reservation::all();
        
        return view('admin.reservationists.edit', compact('reservationist', 'members', 'reservations'));
    }

    public function update(Request $request, Reservationist $reservationist)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'reservation_id' => 'required|exists:reservations,id',
        ]);



        $reservationist->update($validated);

        return redirect()->route('reservationists.index')
            ->with('success', 'Reservationist updated successfully.');
    }

    public function destroy(Reservationist $reservationist)
    {
        $reservationist->delete();

        return redirect()->route('reservationists.index')
            ->with('success', 'Reservationist deleted successfully.');
    }
}