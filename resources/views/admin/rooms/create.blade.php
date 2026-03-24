<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-lg font-semibold text-slate-200">Add New Room</h2>
            <div class="w-8 h-[2px] bg-[#C9A84C] mt-2 opacity-70"></div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#0F172A] min-h-screen">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-[#111827] border border-slate-700/50 rounded-xl p-8 shadow-sm">

                <form method="POST" action="{{ route('admin.rooms.store') }}">
                    @csrf

                    <div class="space-y-5">

                        {{-- Room Name --}}
                        <div>
                            <label class="block text-sm text-slate-400 mb-1">Room Name</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                   class="w-full bg-[#0F172A] border border-slate-700/50
                                          text-slate-200 rounded-lg px-3 py-2 text-sm
                                          focus:outline-none focus:ring-1 focus:ring-[#C9A84C]/40">

                            @error('name')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Type & Capacity --}}
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm text-slate-400 mb-1">Type</label>
                                <select name="type"
                                        class="w-full bg-[#0F172A] border border-slate-700/50
                                               text-slate-200 rounded-lg px-3 py-2 text-sm
                                               focus:outline-none focus:ring-1 focus:ring-[#C9A84C]/40">
                                    <option value="Standard">Standard</option>
                                    <option value="Deluxe">Deluxe</option>
                                    <option value="Suite">Suite</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm text-slate-400 mb-1">Capacity</label>
                                <input type="number" name="capacity" value="{{ old('capacity') }}" min="1"
                                       class="w-full bg-[#0F172A] border border-slate-700/50
                                              text-slate-200 rounded-lg px-3 py-2 text-sm
                                              focus:outline-none focus:ring-1 focus:ring-[#C9A84C]/40">
                            </div>
                        </div>

                        {{-- Price --}}
                        <div>
                            <label class="block text-sm text-slate-400 mb-1">Price Per Night (PHP)</label>
                            <input type="number" name="price_per_night" step="0.01"
                                   value="{{ old('price_per_night') }}"
                                   class="w-full bg-[#0F172A] border border-slate-700/50
                                          text-slate-200 rounded-lg px-3 py-2 text-sm
                                          focus:outline-none focus:ring-1 focus:ring-[#C9A84C]/40">
                        </div>

                        {{-- Description --}}
                        <div>
                            <label class="block text-sm text-slate-400 mb-1">Description</label>
                            <textarea name="description" rows="3"
                                      class="w-full bg-[#0F172A] border border-slate-700/50
                                             text-slate-200 rounded-lg px-3 py-2 text-sm
                                             focus:outline-none focus:ring-1 focus:ring-[#C9A84C]/40">{{ old('description') }}</textarea>
                        </div>

                        {{-- Amenities --}}
                        <div>
                            <label class="block text-sm text-slate-400 mb-1">Amenities</label>
                            <input type="text" name="amenities"
                                   value="{{ old('amenities') }}"
                                   placeholder="e.g. WiFi, AC, TV, Hot Water"
                                   class="w-full bg-[#0F172A] border border-slate-700/50
                                          text-slate-200 rounded-lg px-3 py-2 text-sm
                                          focus:outline-none focus:ring-1 focus:ring-[#C9A84C]/40">
                        </div>

                    </div>

                    {{-- Buttons --}}
                    <div class="flex gap-3 mt-8">

                        <button type="submit"
                                class="px-6 py-2 rounded-lg text-sm
                                       bg-blue-900/40 text-blue-300 border border-blue-700/40
                                       hover:bg-blue-800/60 transition">
                            Save Room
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