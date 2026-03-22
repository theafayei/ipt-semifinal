<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">Dashboard</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                    <p class="text-sm text-slate-500">Total Rooms</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalRooms }}</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                    <p class="text-sm text-slate-500">Available Now</p>
                    <p class="text-3xl font-bold text-green-600 mt-1">{{ $availableRooms }}</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                    <p class="text-sm text-slate-500">Check-ins Today</p>
                    <p class="text-3xl font-bold text-blue-600 mt-1">{{ $todayReservations }}</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                    <p class="text-sm text-slate-500">Revenue This Month</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">
                        PHP {{ number_format($monthlyRevenue, 2) }}
                    </p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>