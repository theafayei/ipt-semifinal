<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-lg font-semibold text-slate-200">Rooms</h2>
                <div class="w-8 h-[2px] bg-[#C9A84C] mt-2 opacity-70"></div>
            </div>

            <a href="{{ route('admin.rooms.create') }}"
               class="px-4 py-2 text-sm rounded-lg
                      bg-[#111827] text-slate-200 border border-slate-700/50
                      hover:border-[#C9A84C]/40 hover:text-white transition">
                + Add Room
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-[#0F172A] min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-500/10 border border-green-500/20 text-green-400
                            px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-[#111827] rounded-xl border border-slate-700/50 overflow-hidden">

                <table class="w-full text-sm">
                    <thead class="border-b border-slate-700/50 bg-[#0B1220]">
                        <tr class="text-slate-400 text-xs uppercase tracking-wide">
                            <th class="text-left px-6 py-3">Room</th>
                            <th class="text-left px-6 py-3">Type</th>
                            <th class="text-left px-6 py-3">Capacity</th>
                            <th class="text-left px-6 py-3">Price/Night</th>
                            <th class="text-left px-6 py-3">Status</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-700/50">
                        @forelse($rooms as $room)
                        <tr class="hover:bg-slate-800/40 transition">

                            <td class="px-6 py-4 text-slate-200 font-medium">
                                {{ $room->name }}
                            </td>

                            <td class="px-6 py-4 text-slate-400">
                                {{ $room->type }}
                            </td>

                            <td class="px-6 py-4 text-slate-400">
                                {{ $room->capacity }} pax
                            </td>

                            <td class="px-6 py-4 text-slate-200">
                                PHP {{ number_format($room->price_per_night, 2) }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs rounded-md
                                    {{ $room->status === 'available'
                                        ? 'bg-green-500/10 text-green-400 border border-green-500/20'
                                        : 'bg-amber-500/10 text-amber-400 border border-amber-500/20' }}">
                                    {{ ucfirst($room->status) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-right space-x-3">
                                <a href="{{ route('admin.rooms.edit', $room) }}"
                                   class="text-blue-400 hover:text-blue-300 text-xs transition">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.rooms.destroy', $room) }}"
                                      class="inline"
                                      onsubmit="return confirm('Delete this room?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-400 hover:text-red-300 text-xs transition">
                                        Delete
                                    </button>
                                </form>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                No rooms yet. Add your first room.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="px-6 py-4 border-t border-slate-700/50">
                    {{ $rooms->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>