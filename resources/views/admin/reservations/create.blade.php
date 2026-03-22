<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-slate-800">Add Walk-in Booking</h2>
            <a href="{{ route('admin.reservations.index') }}"
               class="text-sm text-slate-500 hover:underline">← Back</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-8">
                <form method="POST" action="{{ route('admin.reservations.adminStore') }}">
                    @csrf
                    <div class="space-y-5">

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Client</label>
                            <select name="user_id" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                                <option value="">Select a client...</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('user_id') == $client->id ? 'selected' : '' }}>
                                        {{ $client->name }} ({{ $client->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Room</label>
                            <select name="room_id" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                                <option value="">Select a room...</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                        {{ $room->name }} — PHP {{ number_format($room->price_per_night, 2) }}/night
                                    </option>
                                @endforeach
                            </select>
                            @error('room_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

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
                            Confirm Booking & Send Email
                        </button>
                        <a href="{{ route('admin.reservations.index') }}"
                           class="px-6 py-2 text-slate-600 text-sm hover:underline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>