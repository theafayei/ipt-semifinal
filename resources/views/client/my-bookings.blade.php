<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">My Bookings</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-700
                            px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="space-y-4">
                @forelse($reservations as $r)
                <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-semibold text-slate-800">{{ $r->room->name }}</p>
                            <p class="text-sm text-slate-500 mt-1">
                                Ref: <span class="font-mono">{{ $r->booking_ref }}</span>
                            </p>
                            <p class="text-sm text-slate-500">
                                {{ $r->check_in->format('M j, Y') }} &rarr;
                                {{ $r->check_out->format('M j, Y') }}
                                &middot; {{ $r->nights }} nights
                            </p>
                        </div>
                        <div class="text-right flex flex-col items-end gap-2">
                            <p class="font-bold text-slate-800">
                                PHP {{ number_format($r->total_amount, 2) }}
                            </p>
                            <span class="text-xs px-2 py-1 rounded-full
                                {{ $r->status === 'confirmed'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-red-100 text-red-600' }}">
                                {{ ucfirst($r->status) }}
                            </span>
                            <div class="flex gap-3 mt-1">
                                <a href="{{ route('reservations.pdf', $r) }}"
                                   class="text-xs text-blue-600 hover:underline">
                                    Download PDF
                                </a>
                                @if($r->status === 'confirmed')
                                <form method="POST"
                                      action="{{ route('reservations.clientCancel', $r) }}">
                                    @csrf @method('PATCH')
                                    <button class="text-xs text-red-500 hover:underline">Cancel</button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="bg-white rounded-xl border border-slate-100 p-10 text-center text-slate-400">
                    No bookings yet.
                    <a href="{{ route('rooms.browse') }}" class="text-blue-600 hover:underline ml-1">Browse rooms</a>
                </div>
                @endforelse
            </div>
            <div class="mt-6">{{ $reservations->links() }}</div>
        </div>
    </div>
</x-app-layout>