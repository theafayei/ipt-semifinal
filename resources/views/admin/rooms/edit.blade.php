<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">Edit Room</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-8">
                <form method="POST" action="{{ route('admin.rooms.update', $room) }}">
                    @csrf @method('PUT')
                    <div class="space-y-5">

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Room Name</label>
                            <input type="text" name="name" value="{{ old('name', $room->name) }}"
                                   class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Type</label>
                                <select name="type" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                                    @foreach(['Standard','Deluxe','Suite'] as $type)
                                        <option value="{{ $type }}" {{ $room->type === $type ? 'selected' : '' }}>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Capacity</label>
                                <input type="number" name="capacity" value="{{ old('capacity', $room->capacity) }}" min="1"
                                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Price Per Night (PHP)</label>
                            <input type="number" name="price_per_night" step="0.01"
                                   value="{{ old('price_per_night', $room->price_per_night) }}"
                                   class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                            <textarea name="description" rows="3"
                                      class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">{{ old('description', $room->description) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Amenities</label>
                            <input type="text" name="amenities"
                                   value="{{ old('amenities', $room->amenities) }}"
                                   class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                        </div>

                    </div>
                    <div class="flex gap-3 mt-8">
                        <button type="submit"
                                class="px-6 py-2 bg-slate-900 text-white text-sm rounded-lg hover:bg-slate-700">
                            Update Room
                        </button>
                        <a href="{{ route('admin.rooms.index') }}"
                           class="px-6 py-2 text-slate-600 text-sm hover:underline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>