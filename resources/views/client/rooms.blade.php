<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">Available Rooms</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($rooms as $room)
                <div class="bg-white rounded-xl shadow-sm border border-slate-100
                             overflow-hidden hover:shadow-md transition">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="font-semibold text-slate-800">{{ $room->name }}</h3>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ $room->type }} &middot; up to {{ $room->capacity }} guests
                                </p>
                            </div>
                            <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full font-medium">
                                Available
                            </span>
                        </div>
                        <p class="text-sm text-slate-600 mb-4">{{ $room->description }}</p>
                        <div class="flex justify-between items-center pt-4 border-t border-slate-100">
                            <p class="text-lg font-bold text-slate-800">
                                PHP {{ number_format($room->price_per_night, 2) }}
                                <span class="text-sm font-normal text-slate-400">/night</span>
                            </p>
                            <a href="{{ route('reservations.create', $room) }}"
                               class="px-4 py-2 bg-slate-900 text-white text-sm rounded-lg hover:bg-slate-700">
                                Book Now
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center text-slate-400 py-16">
                    No available rooms at the moment.
                </div>
                @endforelse
            </div>
            <div class="mt-6">{{ $rooms->links() }}</div>
        </div>
    </div>
</x-app-layout>