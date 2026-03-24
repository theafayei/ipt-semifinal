<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReservationController extends Controller
{
    //admin

   
    public function adminIndex()
    {
        $reservations = Reservation::with(['user', 'room'])
                                   ->latest()
                                   ->paginate(8);
        return view('admin.reservations.index', compact('reservations'));
    }

    
    public function adminCreate()
    {
        $rooms   = Room::where('status', 'available')->orderBy('name')->get();
        $clients = User::where('role', 'client')->orderBy('name')->get();
        return view('admin.reservations.create', compact('rooms', 'clients'));
    }

    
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
        // Observer works

        return redirect()->route('admin.reservations.show', $reservation)
                         ->with('success', 'Booking added! Confirmation email sent to client.');
    }

    
    public function show(Reservation $reservation)
    {
        $reservation->load('room', 'user');
        return view('admin.reservations.show', compact('reservation'));
    }

   
    public function cancel(Reservation $reservation)
    {
        $reservation->update(['status' => 'cancelled']);
        // Observer fires 
        return back()->with('success', 'Reservation cancelled.');
    }

    //client

 
    public function create(Room $room)
    {
        abort_if($room->status !== 'available', 422, 'Room is not available.');
        return view('client.reserve', compact('room'));
    }

    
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
        // Observer fires

        return redirect()->route('reservations.my')
                         ->with('success', 'Booking confirmed! Check your email.');
    }

    
    public function clientIndex()
    {
        $reservations = auth()->user()
                              ->reservations()
                              ->with('room')
                              ->latest()
                              ->paginate(10);
        return view('client.my-bookings', compact('reservations'));
    }

    
    public function clientCancel(Reservation $reservation)
    {
        abort_if($reservation->user_id !== auth()->id(), 403);
        $reservation->update(['status' => 'cancelled']);
        // Observer fires 
        return back()->with('success', 'Reservation cancelled.');
    }
}