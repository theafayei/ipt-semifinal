<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-slate-800">Booking Confirmed</h2>
            <a href="{{ route('admin.reservations.index') }}"
               class="text-sm text-slate-500 hover:underline">← All Reservations</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700
                            px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-8">

                <div class="bg-slate-50 border-l-4 border-slate-900 px-5 py-4 rounded-lg mb-6">
                    <p class="text-xs text-slate-500 mb-1">Booking Reference</p>
                    <p class="text-lg font-mono font-bold text-slate-800">
                        {{ $reservation->booking_ref }}
                    </p>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500">Guest</span>
                        <span class="font-medium text-slate-800">{{ $reservation->user->name }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500">Email</span>
                        <span class="text-slate-800">{{ $reservation->user->email }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500">Room</span>
                        <span class="font-medium text-slate-800">{{ $reservation->room->name }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500">Check-in</span>
                        <span class="text-slate-800">{{ $reservation->check_in->format('F j, Y') }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500">Check-out</span>
                        <span class="text-slate-800">{{ $reservation->check_out->format('F j, Y') }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500">Nights</span>
                        <span class="text-slate-800">{{ $reservation->nights }}</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-slate-500 font-semibold">Total Amount</span>
                        <span class="text-lg font-bold text-slate-800">
                            PHP {{ number_format($reservation->total_amount, 2) }}
                        </span>
                    </div>
                </div>

                <div class="flex gap-3 mt-8">
                    <a href="{{ route('admin.reservations.pdfStream', $reservation) }}"
                       target="_blank"
                       class="px-5 py-2 bg-slate-900 text-white text-sm rounded-lg hover:bg-slate-700">
                        View Receipt (PDF)
                    </a>
                    <a href="{{ route('reservations.pdf', $reservation) }}"
                       class="px-5 py-2 border border-slate-300 text-slate-700 text-sm
                              rounded-lg hover:bg-slate-50">
                        Download Receipt
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>