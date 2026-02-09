<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Reservationist;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $member = auth()->user();
        
        // Get events created by this member
        $events = Event::where('member_id', $member->id)
            ->with(['reservation', 'specialGuest'])
            ->paginate(10);
        
        return view('member.events.index', compact('events'));
    }

    public function create()
    {
        $member = auth()->user();
        
        // Get only reservations that this member has made (through reservationists table)
        $reservations = Reservation::whereHas('reservationists', function($query) use ($member) {
            $query->where('user_id', $member->id);
        })->get();
        
        // Get users with 'guest' role as potential special guests
        $guests = User::where('role', 'guest')->get();
        
        return view('member.events.create', compact('reservations', 'guests'));
    }

    public function store(Request $request)
    {
        $member = auth()->user();
        
        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'special_guest_id' => 'nullable|exists:users,id',
            'number_of_guests' => 'required|integer|min:0',
        ]);

        // Check if the member has this reservation
        $hasReservation = Reservationist::where('user_id', $member->id)
            ->where('reservation_id', $validated['reservation_id'])
            ->exists();

        if (!$hasReservation) {
            return back()->withErrors(['reservation_id' => 'You do not have this reservation.']);
        }

        // Check if special guest is actually a guest role
        if ($request->filled('special_guest_id')) {
            $specialGuest = User::find($validated['special_guest_id']);
            if ($specialGuest->role !== 'guest') {
                return back()->withErrors(['special_guest_id' => 'Special guest must have guest role.']);
            }
        }

        // Check if event already exists for this reservation
        
        Event::create([
            'member_id' => $member->id,
            'reservation_id' => $validated['reservation_id'],
            'special_guest_id' => $validated['special_guest_id'],
            'number_of_guests' => $validated['number_of_guests'],
        ]);

        return redirect()->route('events.index')
            ->with('success', 'Event created successfully.');
    }

    public function edit(Event $event)
    {
        $member = auth()->user();
        
        // Ensure the event belongs to the logged-in member
        if ($event->member_id !== $member->id) {
            abort(403, 'Unauthorized access.');
        }

        // Get only reservations that this member has made
        $reservations = Reservation::whereHas('reservationists', function($query) use ($member) {
            $query->where('user_id', $member->id);
        })->get();
        
        $guests = User::where('role', 'guest')->get();
        
        return view('member.events.edit', compact('event', 'reservations', 'guests'));
    }

    public function update(Request $request, Event $event)
    {
        $member = auth()->user();
        
        // Ensure the event belongs to the logged-in member
        if ($event->member_id !== $member->id) {
            abort(403, 'Unauthorized access.');
        }

        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'special_guest_id' => 'nullable|exists:users,id',
            'number_of_guests' => 'required|integer|min:0',
        ]);

        // Check if the member has this reservation
        $hasReservation = Reservationist::where('user_id', $member->id)
            ->where('reservation_id', $validated['reservation_id'])
            ->exists();

        if (!$hasReservation) {
            return back()->withErrors(['reservation_id' => 'You do not have this reservation.']);
        }

        // Check if special guest is actually a guest role
        if ($request->filled('special_guest_id')) {
            $specialGuest = User::find($validated['special_guest_id']);
            if ($specialGuest->role !== 'guest') {
                return back()->withErrors(['special_guest_id' => 'Special guest must have guest role.']);
            }
        }

        // Check if event already exists for this reservation (excluding current event)
        $existingEvent = Event::where('member_id', $member->id)
            ->where('reservation_id', $validated['reservation_id'])
            ->where('id', '!=', $event->id)
            ->exists();

        if ($existingEvent) {
            return back()->withErrors(['reservation_id' => 'You already have an event for this reservation.']);
        }

        $event->update($validated);

        return redirect()->route('events.index')
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        $member = auth()->user();
        
        // Ensure the event belongs to the logged-in member
        if ($event->member_id !== $member->id) {
            abort(403, 'Unauthorized access.');
        }

        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully.');
    }
}
