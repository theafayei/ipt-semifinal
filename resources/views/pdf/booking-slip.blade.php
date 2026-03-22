<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 13px; color: #1a1a2e; }
    .header { background: #1E3A5F; color: white; padding: 24px 32px; }
    .header h1 { margin: 0; font-size: 24px; letter-spacing: 2px; }
    .header p  { margin: 4px 0 0; font-size: 12px; opacity: 0.8; }
    .body      { padding: 32px; }
    .ref-badge { background: #EBF5FB; border-left: 4px solid #2C5F8A;
                 padding: 10px 16px; margin-bottom: 24px; font-size: 14px; }
    table      { width: 100%; border-collapse: collapse; margin-top: 16px; }
    th         { background: #1E3A5F; color: white; padding: 10px 14px;
                 text-align: left; font-size: 12px; }
    td         { padding: 10px 14px; border-bottom: 1px solid #e0e0e0; }
    .total-row td { background: #1E3A5F; color: white; font-weight: bold; }
    .footer    { margin-top: 40px; font-size: 11px; color: #888;
                 border-top: 1px solid #eee; padding-top: 16px; }
  </style>
</head>
<body>
  <div class="header">
    <h1>VENUEBOOK</h1>
    <p>Room & Venue Reservation System</p>
  </div>
  <div class="body">
    <div class="ref-badge">
      Booking Reference: <strong>{{ $reservation->booking_ref }}</strong>
    </div>
    <p><strong>Guest:</strong> {{ $reservation->user->name }}</p>
    <p><strong>Email:</strong> {{ $reservation->user->email }}</p>
    <table>
      <tr>
        <th>Room</th><th>Type</th><th>Check-in</th>
        <th>Check-out</th><th>Nights</th><th>Amount</th>
      </tr>
      <tr>
        <td>{{ $reservation->room->name }}</td>
        <td>{{ $reservation->room->type }}</td>
        <td>{{ $reservation->check_in->format('M j, Y') }}</td>
        <td>{{ $reservation->check_out->format('M j, Y') }}</td>
        <td>{{ $reservation->nights }}</td>
        <td>PHP {{ number_format($reservation->total_amount, 2) }}</td>
      </tr>
      <tr class="total-row">
        <td colspan="5">TOTAL</td>
        <td>PHP {{ number_format($reservation->total_amount, 2) }}</td>
      </tr>
    </table>
    <div class="footer">
      Generated on {{ now()->format('F j, Y h:i A') }} | VenueBook Reservation System
    </div>
  </div>
</body>
</html>