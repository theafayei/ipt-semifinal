<x-app-layout>
<x-slot name="header">
<div>
<h2 class="text-lg text-slate-200 font-semibold">Add Walk-in Booking</h2>
<div class="w-8 h-[2px] bg-[#C9A84C] mt-2 opacity-70"></div>
</div>
</x-slot>   

<div class="py-8 bg-[#0F172A] min-h-screen">
<div class="max-w-2xl mx-auto px-4">

<div class="bg-[#111827] border border-slate-700/50 rounded-xl p-8">    
                <form method="POST" action="{{ route('admin.reservations.adminStore') }}">
                    @csrf
                    <div class="space-y-5">

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1 text-white">Client</label>
                            <select name="user_id" class="w-full mb-4 bg-[#0F172A] border border-slate-700/50 text-slate-200 rounded-lg px-3 py-2">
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
                            <label class="block text-sm font-medium text-slate-700 mb-1 text-white">Room</label>
                            <select name="room_id" class="w-full mb-4 bg-[#0F172A] border border-slate-700/50 text-slate-200 rounded-lg px-3 py-2">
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
                                <label class="block text-sm font-medium text-slate-700 mb-1 text-white">Check-in Date</label>
                                <input type="date" name="check_in" value="{{ old('check_in') }}"
                                       min="{{ now()->toDateString() }}"
                                       class="w-full mb-4 bg-[#0F172A] border border-slate-700/50 text-slate-200 rounded-lg px-3 py-2">
                                @error('check_in')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1 text-white">Check-out Date</label>
                                <input type="date" name="check_out" value="{{ old('check_out') }}"
                                       class="w-full mb-4 bg-[#0F172A] border border-slate-700/50 text-slate-200 rounded-lg px-3 py-2">
                                @error('check_out')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1 text-white">
                                Special Requests (optional)
                            </label>
                            <textarea name="special_requests" rows="3"
                                     class="w-full bg-[#0F172A] border border-slate-700/50 text-slate-200 rounded-lg px-3 py-2"></textarea>

                    </div>
                    <div class="flex gap-3 mt-8">
<button class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-500">
Confirm Booking
</button>
                        <a href="{{ route('admin.reservations.index') }}"
                           class="px-6 py-2 bg-red-900/40 text-red-300 border border-red-700/40 rounded-lg">Cancel</a>
                    </div>
                </form>
            </div>  
        </div>
    </div>
</x-app-layout>