<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">
            Welcome back, {{ auth()->user()->name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-base font-semibold text-slate-700">Recent Bookings</h3>
                <a href="{{ route('rooms.browse') }}"
                   class="px-4 py-2 bg-slate-900 text-white text-sm rounded-lg hover:bg-slate-700">
                    Browse Rooms
                </a>
            </div>

            @forelse($myReservations as $r)
            <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5 mb-4
                         flex justify-between items-center">
                <div>
                    <p class="font-medium text-slate-800">{{ $r->room->name }}</p>
                    <p class="text-sm text-slate-500 mt-0.5">
                        {{ $r->check_in->format('M j') }} — {{ $r->check_out->format('M j, Y') }}
                        &middot; {{ $r->nights }} nights
                    </p>
                </div>
                <div class="text-right">
                    <p class="font-semibold text-slate-800">PHP {{ number_format($r->total_amount, 2) }}</p>
                    <span class="text-xs px-2 py-1 rounded-full
                        {{ $r->status === 'confirmed' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                        {{ ucfirst($r->status) }}
                    </span>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-10 text-center text-slate-400">
                No bookings yet.
                <a href="{{ route('rooms.browse') }}" class="text-blue-600 hover:underline ml-1">Book a room</a>
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>