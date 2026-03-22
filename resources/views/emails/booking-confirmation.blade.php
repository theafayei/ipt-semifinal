<x-mail::message>
# Booking Confirmed

Hello {{ $reservation->user->name }},

Your reservation has been confirmed. Here are your details:

<x-mail::table>
| Detail | Info |
| --- | --- |
| Booking Ref | {{ $reservation->booking_ref }} |
| Room | {{ $reservation->room->name }} |
| Check-in | {{ $reservation->check_in->format('F j, Y') }} |
| Check-out | {{ $reservation->check_out->format('F j, Y') }} |
| Nights | {{ $reservation->nights }} |
| Total Amount | PHP {{ number_format($reservation->total_amount, 2) }} |
</x-mail::table>

Thank you for choosing VenueBook.

Thanks,
{{ config('app.name') }}
</x-mail::message>