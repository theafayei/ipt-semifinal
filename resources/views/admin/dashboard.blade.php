<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-200 tracking-wide">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-8 bg-[#0F172A] min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                {{-- Total Rooms --}}
                <div class="bg-[#111827] border border-slate-700/50 rounded-xl p-6
                            hover:border-[#C9A84C]/40 transition duration-200">
                    <p class="text-xs uppercase tracking-wide text-slate-400">
                        Total Rooms
                    </p>
                    <p class="text-3xl font-semibold text-white mt-2">
                        {{ $totalRooms }}
                    </p>
                    <div class="w-6 h-[2px] bg-[#C9A84C] mt-4 opacity-70"></div>
                </div>

                {{-- Available Rooms --}}
                <div class="bg-[#111827] border border-slate-700/50 rounded-xl p-6
                            hover:border-[#C9A84C]/40 transition duration-200">
                    <p class="text-xs uppercase tracking-wide text-slate-400">
                        Available Now
                    </p>
                    <p class="text-3xl font-semibold text-green-400 mt-2">
                        {{ $availableRooms }}
                    </p>
                    <div class="w-6 h-[2px] bg-[#C9A84C] mt-4 opacity-70"></div>
                </div>

                {{-- Check-ins --}}
                <div class="bg-[#111827] border border-slate-700/50 rounded-xl p-6
                            hover:border-[#C9A84C]/40 transition duration-200">
                    <p class="text-xs uppercase tracking-wide text-slate-400">
                        Check-ins Today
                    </p>
                    <p class="text-3xl font-semibold text-blue-400 mt-2">
                        {{ $todayReservations }}
                    </p>
                    <div class="w-6 h-[2px] bg-[#C9A84C] mt-4 opacity-70"></div>
                </div>

                {{-- Revenue --}}
                <div class="bg-[#111827] border border-slate-700/50 rounded-xl p-6
                            hover:border-[#C9A84C]/40 transition duration-200">
                    <p class="text-xs uppercase tracking-wide text-slate-400">
                        Revenue This Month
                    </p>
                    <p class="text-3xl font-semibold text-white mt-2">
                        PHP {{ number_format($monthlyRevenue, 2) }}
                    </p>
                    <div class="w-6 h-[2px] bg-[#C9A84C] mt-4 opacity-70"></div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>