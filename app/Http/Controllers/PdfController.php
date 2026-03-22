<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Spatie\LaravelPdf\Facades\Pdf;

class PdfController extends Controller
{
    // ── Admin ─────────────────────────────────────────────────────────────────

    // Admin: show report filter page + table
    public function reportIndex(Request $request)
    {
        $selectedMonth = $request->input('month');
        $selectedYear  = $request->input('year');

        $reservations = null;
        $total        = 0;

        if ($selectedMonth && $selectedYear) {
            $reservations = Reservation::with(['user', 'room'])
                ->where('status', 'confirmed')
                ->whereMonth('check_in', $selectedMonth)
                ->whereYear('check_in', $selectedYear)
                ->orderBy('check_in')
                ->get();

            $total = $reservations->sum('total_amount');
        }

        return view('admin.reports', compact(
            'reservations', 'total', 'selectedMonth', 'selectedYear'
        ));
    }

    // Admin: download monthly summary PDF
    public function monthlySummary(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year'  => 'required|integer|min:2020',
        ]);

        $reservations = Reservation::with(['user', 'room'])
            ->where('status', 'confirmed')
            ->whereMonth('check_in', $request->month)
            ->whereYear('check_in', $request->year)
            ->orderBy('check_in')
            ->get();

        $total = $reservations->sum('total_amount');
        $month = \Carbon\Carbon::create($request->year, $request->month, 1)
                               ->format('F Y');

        return Pdf::view('pdf.monthly-summary', compact('reservations', 'total', 'month'))
                  ->name('report-' . $month . '.pdf')
                  ->download();
    }

    // Admin: view booking slip in browser (stream)
    public function bookingSlipStream(Reservation $reservation)
    {
        $reservation->load('room', 'user');

        return Pdf::view('pdf.booking-slip', compact('reservation'))
                  ->name('booking-' . $reservation->booking_ref . '.pdf')
                  ->inline();
    }

    // ── Client ────────────────────────────────────────────────────────────────

    // Client: download their own booking slip
    public function bookingSlip(Reservation $reservation)
    {
        abort_if($reservation->user_id !== auth()->id(), 403);
        $reservation->load('room', 'user');

        return Pdf::view('pdf.booking-slip', compact('reservation'))
                  ->name('booking-' . $reservation->booking_ref . '.pdf')
                  ->download();
    }
}