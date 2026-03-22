<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReservationController extends Controller
{
    // ── Admin ─────────────────────────────────────────────────────────────────

    // Admin: view all reservations
    public function adminIndex()
    {
        $reservations = Reservation::with(['user', 'room'])
                                   ->latest()
                                   ->paginate(8);
        return view('admin.reservations.index', compact('reservations'));
    }

    // Admin: show walk-in booking form
    public function adminCreate()
    {
        $rooms   = Room::where('status', 'available')->orderBy('name')->get();
        $clients = User::where('role', 'client')->orderBy('name')->get();
        return view('admin.reservations.create', compact('rooms', 'clients'));
    }

    // Admin: store walk-in booking
    public function adminStore(Request $request)
    {
        $data = $request->validate([
            'user_id'          => 'required|exists:users,id',
            'room_id'          => 'required|exists:rooms,id',
            'check_in'         => 'required|date|after_or_equal:today',
            'check_out'        => 'required|date|after:check_in',
            'special_requests' => 'nullable|string',
        ]);

        $room   = Room::findOrFail($data['room_id']);
        $nights = now()->parse($data['check_in'])->diffInDays($data['check_out']);

        $reservation = Reservation::create([
            'user_id'          => $data['user_id'],
            'room_id'          => $room->id,
            'check_in'         => $data['check_in'],
            'check_out'        => $data['check_out'],
            'nights'           => $nights,
            'total_amount'     => $nights * $room->price_per_night,
            'status'           => 'confirmed',
            'special_requests' => $data['special_requests'] ?? null,
            'booking_ref'      => 'VB-' . strtoupper(Str::random(8)),
        ]);
        // Observer fires here → room marked reserved + email dispatched to queue

        return redirect()->route('admin.reservations.show', $reservation)
                         ->with('success', 'Booking added! Confirmation email sent to client.');
    }

    // Admin: show single reservation detail
    public function show(Reservation $reservation)
    {
        $reservation->load('room', 'user');
        return view('admin.reservations.show', compact('reservation'));
    }

    // Admin: cancel any reservation
    public function cancel(Reservation $reservation)
    {
        $reservation->update(['status' => 'cancelled']);
        // Observer fires → room status reverts to available
        return back()->with('success', 'Reservation cancelled.');
    }

    // ── Client ────────────────────────────────────────────────────────────────

    // Client: show booking form
    public function create(Room $room)
    {
        abort_if($room->status !== 'available', 422, 'Room is not available.');
        return view('client.reserve', compact('room'));
    }

    // Client: submit booking
    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id'          => 'required|exists:rooms,id',
            'check_in'         => 'required|date|after_or_equal:today',
            'check_out'        => 'required|date|after:check_in',
            'special_requests' => 'nullable|string',
        ]);

        $room   = Room::findOrFail($data['room_id']);
        $nights = now()->parse($data['check_in'])->diffInDays($data['check_out']);

        Reservation::create([
            'user_id'          => auth()->id(),
            'room_id'          => $room->id,
            'check_in'         => $data['check_in'],
            'check_out'        => $data['check_out'],
            'nights'           => $nights,
            'total_amount'     => $nights * $room->price_per_night,
            'status'           => 'confirmed',
            'special_requests' => $data['special_requests'] ?? null,
            'booking_ref'      => 'VB-' . strtoupper(Str::random(8)),
        ]);
        // Observer fires here → room marked reserved + email dispatched to queue

        return redirect()->route('reservations.my')
                         ->with('success', 'Booking confirmed! Check your email.');
    }

    // Client: view own bookings
    public function clientIndex()
    {
        $reservations = auth()->user()
                              ->reservations()
                              ->with('room')
                              ->latest()
                              ->paginate(10);
        return view('client.my-bookings', compact('reservations'));
    }

    // Client: cancel own booking
    public function clientCancel(Reservation $reservation)
    {
        abort_if($reservation->user_id !== auth()->id(), 403);
        $reservation->update(['status' => 'cancelled']);
        // Observer fires → room status reverts to available
        return back()->with('success', 'Reservation cancelled.');
    }
}