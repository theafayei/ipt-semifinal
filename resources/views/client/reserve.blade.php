<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">Book a Room</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-slate-900 text-white rounded-xl p-6 mb-6">
                <h3 class="text-lg font-bold">{{ $room->name }}</h3>
                <p class="text-slate-400 text-sm mt-1">
                    {{ $room->type }} &middot; {{ $room->capacity }} guests max
                </p>
                <p class="text-2xl font-bold mt-3">
                    PHP {{ number_format($room->price_per_night, 2) }}
                    <span class="text-sm font-normal text-slate-400">/night</span>
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-8">
                <form method="POST" action="{{ route('reservations.store') }}">
                    @csrf
                    <input type="hidden" name="room_id" value="{{ $room->id }}">

                    <div class="space-y-5">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Check-in Date</label>
                                <input type="date" name="check_in" value="{{ old('check_in') }}"
                                       min="{{ now()->toDateString() }}"
                                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                                @error('check_in')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Check-out Date</label>
                                <input type="date" name="check_out" value="{{ old('check_out') }}"
                                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                                @error('check_out')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">
                                Special Requests (optional)
                            </label>
                            <textarea name="special_requests" rows="3"
                                      class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">{{ old('special_requests') }}</textarea>
                        </div>
                    </div>

                    <div class="flex gap-3 mt-8">
                        <button type="submit"
                                class="px-6 py-2 bg-slate-900 text-white text-sm rounded-lg hover:bg-slate-700">
                            Confirm Booking
                        </button>
                        <a href="{{ route('rooms.browse') }}"
                           class="px-6 py-2 text-slate-600 text-sm hover:underline">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>