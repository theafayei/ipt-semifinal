<?php

namespace App\Observers;

use App\Models\Reservation;
use App\Jobs\SendBookingConfirmationJob;

class ReservationObserver
{
    /**
     * Handle the Reservation "created" event.
     */
public function created(Reservation $reservation): void
{
    if ($reservation->check_in->isToday() || $reservation->check_in->isFuture()) {
        $reservation->room->update(['status' => 'reserved']);
    }


    SendBookingConfirmationJob::dispatch($reservation);
}
    /**
     * Handle the Reservation "updated" event.
     */
public function updated(Reservation $reservation): void
{
    if ($reservation->isDirty('status') &&
        $reservation->status === 'cancelled') {
        $reservation->room->update(['status' => 'available']);
    }
}

    /**
     * Handle the Reservation "deleted" event.
     */
    public function deleted(Reservation $reservation): void
    {
        //
    }

    /**
     * Handle the Reservation "restored" event.
     */
    public function restored(Reservation $reservation): void
    {
        //
    }

    /**
     * Handle the Reservation "force deleted" event.
     */
    public function forceDeleted(Reservation $reservation): void
    {
        //
    }
}
