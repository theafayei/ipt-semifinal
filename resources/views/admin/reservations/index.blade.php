<x-app-layout>
<x-slot name="header">
    <div class="flex justify-between items-center">
        <h2 class="text-xl font-semibold text-slate-800">All Reservations</h2>
        <a href="{{ route('admin.reservations.adminCreate') }}"
           class="px-4 py-2 bg-slate-900 text-white text-sm rounded-lg hover:bg-slate-700">
            + Add Booking
        </a>
    </div>
</x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="text-left px-5 py-3 text-slate-500 font-medium">Ref</th>
                            <th class="text-left px-5 py-3 text-slate-500 font-medium">Guest</th>
                            <th class="text-left px-5 py-3 text-slate-500 font-medium">Room</th>
                            <th class="text-left px-5 py-3 text-slate-500 font-medium">Check-in</th>
                            <th class="text-left px-5 py-3 text-slate-500 font-medium">Check-out</th>
                            <th class="text-left px-5 py-3 text-slate-500 font-medium">Total</th>
                            <th class="text-left px-5 py-3 text-slate-500 font-medium">Status</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($reservations as $r)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 font-mono text-xs text-slate-600">{{ $r->booking_ref }}</td>
                            <td class="px-5 py-4 text-slate-800">{{ $r->user->name }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $r->room->name }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $r->check_in->format('M j, Y') }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $r->check_out->format('M j, Y') }}</td>
                            <td class="px-5 py-4 font-medium text-slate-800">
                                PHP {{ number_format($r->total_amount, 2) }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="px-2 py-1 rounded-full text-xs font-medium
                                    {{ $r->status === 'confirmed'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-red-100 text-red-600' }}">
                                    {{ ucfirst($r->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                @if($r->status === 'confirmed')
                                <form method="POST" action="{{ route('admin.reservations.cancel', $r) }}">
                                    @csrf @method('PATCH')
                                    <button class="text-red-500 text-xs hover:underline">Cancel</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-slate-400">
                                No reservations found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $reservations->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>