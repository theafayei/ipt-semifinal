<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1a1a2e; }
    .header { background: #1E3A5F; color: white; padding: 20px 28px; }
    .header h1 { margin: 0; font-size: 20px; letter-spacing: 2px; }
    .header p  { margin: 4px 0 0; font-size: 11px; opacity: 0.8; }
    .body      { padding: 24px 28px; }
    .period    { font-size: 15px; font-weight: bold; margin-bottom: 16px; color: #1E3A5F; }
    table      { width: 100%; border-collapse: collapse; }
    th         { background: #2C5F8A; color: white; padding: 9px 12px;
                 text-align: left; font-size: 11px; }
    td         { padding: 8px 12px; border-bottom: 1px solid #e8e8e8; }
    tr:nth-child(even) td { background: #F4F8FC; }
    .summary   { margin-top: 24px; text-align: right; }
    .grand     { background: #1E3A5F; color: white; padding: 12px 20px;
                 display: inline-block; font-size: 14px; }
    .footer    { margin-top: 32px; font-size: 10px; color: #aaa;
                 border-top: 1px solid #eee; padding-top: 12px; }
  </style>
</head>
<body>
  <div class="header">
    <h1>VENUEBOOK</h1>
    <p>Monthly Reservation Summary Report</p>
  </div>
  <div class="body">
    <div class="period">Period: {{ $month }}</div>
    <table>
      <tr>
        <th>#</th><th>Ref</th><th>Guest</th><th>Room</th>
        <th>Check-in</th><th>Check-out</th><th>Nights</th><th>Amount</th>
      </tr>
      @forelse($reservations as $i => $r)
      <tr>
        <td>{{ $i + 1 }}</td>
        <td>{{ $r->booking_ref }}</td>
        <td>{{ $r->user->name }}</td>
        <td>{{ $r->room->name }}</td>
        <td>{{ $r->check_in->format('M j') }}</td>
        <td>{{ $r->check_out->format('M j') }}</td>
        <td>{{ $r->nights }}</td>
        <td>PHP {{ number_format($r->total_amount, 2) }}</td>
      </tr>
      @empty
      <tr>
        <td colspan="8" style="text-align:center;padding:20px;">
          No confirmed reservations for this period.
        </td>
      </tr>
      @endforelse
    </table>
    <div class="summary">
      <div class="grand">GRAND TOTAL: PHP {{ number_format($total, 2) }}</div>
    </div>
    <div class="footer">
      Generated on {{ now()->format('F j, Y h:i A') }} |
      Total Bookings: {{ $reservations->count() }} | VenueBook Admin Report
    </div>
  </div>
</body>
</html>