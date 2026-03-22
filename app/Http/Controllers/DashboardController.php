<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return view('admin.dashboard', [
                'totalRooms'        => Room::count(),
                'availableRooms'    => Room::where('status', 'available')->count(),
                'todayReservations' => Reservation::whereDate('check_in', today())->count(),
                'monthlyRevenue'    => Reservation::where('status', 'confirmed')
                                        ->whereMonth('created_at', now()->month)
                                        ->sum('total_amount'),
            ]);
        }

        return view('client.dashboard', [
            'myReservations' => $user->reservations()
                                    ->with('room')
                                    ->latest()
                                    ->take(3)
                                    ->get(),
        ]);
    }
}