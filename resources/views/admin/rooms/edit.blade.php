<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-lg font-semibold text-slate-200">Edit Room</h2>
            <div class="w-8 h-[2px] bg-[#C9A84C] mt-2 opacity-70"></div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#0F172A] min-h-screen">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#111827] border border-slate-700/50 rounded-xl p-8">

                <form method="POST" action="{{ route('admin.rooms.update', $room) }}">
                    @csrf @method('PUT')

                    <div class="space-y-5">

                        <div>
                            <label class="text-sm text-slate-400">Room Name</label>
                            <input type="text" name="name" value="{{ old('name', $room->name) }}"
                                   class="w-full mt-1 bg-[#0F172A] border border-slate-700/50 text-slate-200 rounded-lg px-3 py-2 text-sm">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-sm text-slate-400">Type</label>
                                <select name="type"
                                        class="w-full mt-1 bg-[#0F172A] border border-slate-700/50 text-slate-200 rounded-lg px-3 py-2 text-sm">
                                    @foreach(['Standard','Deluxe','Suite'] as $type)
                                        <option value="{{ $type }}" {{ $room->type === $type ? 'selected' : '' }}>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="text-sm text-slate-400">Capacity</label>
                                <input type="number" name="capacity"
                                       value="{{ old('capacity', $room->capacity) }}"
                                       class="w-full mt-1 bg-[#0F172A] border border-slate-700/50 text-slate-200 rounded-lg px-3 py-2 text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="text-sm text-slate-400">Price Per Night</label>
                            <input type="number" name="price_per_night"
                                   value="{{ old('price_per_night', $room->price_per_night) }}"
                                   class="w-full mt-1 bg-[#0F172A] border border-slate-700/50 text-slate-200 rounded-lg px-3 py-2 text-sm">
                        </div>

                        <div>
                            <label class="text-sm text-slate-400">Description</label>
                            <textarea name="description" rows="3"
                                class="w-full mt-1 bg-[#0F172A] border border-slate-700/50 text-slate-200 rounded-lg px-3 py-2 text-sm">{{ old('description', $room->description) }}</textarea>
                        </div>

                        <div>
                            <label class="text-sm text-slate-400">Amenities</label>
                            <input type="text" name="amenities"
                                   value="{{ old('amenities', $room->amenities) }}"
                                   class="w-full mt-1 bg-[#0F172A] border border-slate-700/50 text-slate-200 rounded-lg px-3 py-2 text-sm">
                        </div>

                    </div>

                    <div class="flex gap-3 mt-8">
                        <button type="submit"
                                class="px-6 py-2 rounded-lg text-sm
                                       bg-blue-900/40 text-blue-300 border border-blue-700/40
                                       hover:bg-blue-800/60 transition">
                            Update Room
                        </button>

                        <a href="{{ route('admin.rooms.index') }}"
                           class="px-6 py-2 rounded-lg text-sm
                                  bg-red-900/40 text-red-300 border border-red-700/40
                                  hover:bg-red-800/60 transition">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>