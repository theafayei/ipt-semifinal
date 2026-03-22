<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-slate-800">Rooms</h2>
            <a href="{{ route('admin.rooms.create') }}"
               class="px-4 py-2 bg-slate-900 text-white text-sm rounded-lg hover:bg-slate-700">
                + Add Room
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-700
                            px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="text-left px-6 py-3 text-slate-500 font-medium">Room</th>
                            <th class="text-left px-6 py-3 text-slate-500 font-medium">Type</th>
                            <th class="text-left px-6 py-3 text-slate-500 font-medium">Capacity</th>
                            <th class="text-left px-6 py-3 text-slate-500 font-medium">Price/Night</th>
                            <th class="text-left px-6 py-3 text-slate-500 font-medium">Status</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($rooms as $room)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-medium text-slate-800">{{ $room->name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $room->type }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $room->capacity }} pax</td>
                            <td class="px-6 py-4 text-slate-600">
                                PHP {{ number_format($room->price_per_night, 2) }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full text-xs font-medium
                                    {{ $room->status === 'available'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-amber-100 text-amber-700' }}">
                                    {{ ucfirst($room->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-3">
                                <a href="{{ route('admin.rooms.edit', $room) }}"
                                   class="text-blue-600 hover:underline text-xs">Edit</a>
                                <form method="POST"
                                      action="{{ route('admin.rooms.destroy', $room) }}"
                                      class="inline"
                                      onsubmit="return confirm('Delete this room?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:underline text-xs">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-400">
                                No rooms yet. Add your first room.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $rooms->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>