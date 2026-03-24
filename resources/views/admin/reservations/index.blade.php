<x-app-layout>
<x-slot name="header">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-lg font-semibold text-slate-200">All Reservations</h2>
            <div class="w-8 h-[2px] bg-[#C9A84C] mt-2 opacity-70"></div>
        </div>

        <a href="{{ route('admin.reservations.adminCreate') }}"
           class="px-4 py-2 text-sm rounded-lg
                  bg-[#111827] text-slate-200 border border-slate-700/50
                  hover:border-[#C9A84C]/40 hover:text-white transition">
            + Add Booking
        </a>
    </div>
</x-slot>

<div class="py-8 bg-[#0F172A] min-h-screen">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

<div class="bg-[#111827] rounded-xl border border-slate-700/50 overflow-hidden">

<table class="w-full text-sm">
<thead class="border-b border-slate-700/50 bg-[#0B1220]">
<tr class="text-slate-400 text-xs uppercase tracking-wide">
    <th class="px-5 py-3 text-left">Ref</th>
    <th class="px-5 py-3 text-left">Guest</th>
    <th class="px-5 py-3 text-left">Room</th>
    <th class="px-5 py-3 text-left">Check-in</th>
    <th class="px-5 py-3 text-left">Check-out</th>
    <th class="px-5 py-3 text-left">Total</th>
    <th class="px-5 py-3 text-left">Status</th>
    <th class="px-5 py-3"></th>
</tr>
</thead>

<tbody class="divide-y divide-slate-700/50">
@forelse($reservations as $r)
<tr class="hover:bg-slate-800/40 transition">
    <td class="px-5 py-4 font-mono text-xs text-slate-400">{{ $r->booking_ref }}</td>
    <td class="px-5 py-4 text-slate-200">{{ $r->user->name }}</td>
    <td class="px-5 py-4 text-slate-400">{{ $r->room->name }}</td>
    <td class="px-5 py-4 text-slate-400">{{ $r->check_in->format('M j, Y') }}</td>
    <td class="px-5 py-4 text-slate-400">{{ $r->check_out->format('M j, Y') }}</td>

    <td class="px-5 py-4 text-slate-200 font-medium">
        PHP {{ number_format($r->total_amount, 2) }}
    </td>

    <td class="px-5 py-4">
        <span class="px-2 py-1 text-xs rounded-md
            {{ $r->status === 'confirmed'
                ? 'bg-green-500/10 text-green-400 border border-green-500/20'
                : 'bg-red-500/10 text-red-400 border border-red-500/20' }}">
            {{ ucfirst($r->status) }}
        </span>
    </td>

    <td class="px-5 py-4 text-right">
        @if($r->status === 'confirmed')
        <form method="POST" action="{{ route('admin.reservations.cancel', $r) }}">
            @csrf @method('PATCH')
            <button class="px-3 py-1 rounded-md text-xs bg-red-900/40 text-red-300 border border-red-500/40 hover:bg-red-800/60 transition">
                Cancel
            </button>
        </form>
        @endif
    </td>
</tr>
@empty
<tr>
<td colspan="8" class="px-5 py-12 text-center text-slate-500">
    No reservations found.
</td>
</tr>
@endforelse
</tbody>
</table>

<div class="px-6 py-4 border-t border-slate-700/50">
    {{ $reservations->links() }}
</div>

</div>
</div>
</div>
</x-app-layout>