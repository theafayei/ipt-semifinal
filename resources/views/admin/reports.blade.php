<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-lg font-semibold text-slate-200">Reports</h2>
            <div class="w-8 h-[2px] bg-[#C9A84C] mt-2 opacity-70"></div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#0F172A] min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Filters -->
            <div class="bg-[#111827] rounded-xl border border-slate-700/50 p-6 mb-6">
                <form method="GET" action="{{ route('admin.reports') }}"
                      class="flex flex-wrap gap-4 items-end">

                    <div>
                        <label class="block text-xs uppercase tracking-wide text-slate-400 mb-1">
                            Month
                        </label>
                        <select name="month"
                                class="bg-[#0F172A] border border-slate-700/50 text-slate-200
                                       rounded-lg px-3 py-2 text-sm">
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}"
                                    {{ ($selectedMonth ?? now()->month) == $m ? 'selected' : '' }}>
                                    {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wide text-slate-400 mb-1">
                            Year
                        </label>
                        <input type="number" name="year"
                               value="{{ $selectedYear ?? now()->year }}"
                               min="2020"
                               class="bg-[#0F172A] border border-slate-700/50 text-slate-200
                                      rounded-lg px-3 py-2 text-sm w-28">
                    </div>

                    <button type="submit"
                            class="px-5 py-2 bg-purple-600/90 text-white rounded-lg
       hover:bg-purple-500 transition">
                        View Report
                    </button>
                </form>
            </div>

            @isset($reservations)
            <div class="bg-[#111827] rounded-xl border border-slate-700/50 overflow-hidden">

                <!-- Header -->
                <div class="flex justify-between items-center px-6 py-4 border-b border-slate-700/50">
                    <div>
                        <h3 class="text-slate-200 font-semibold">
                            {{ DateTime::createFromFormat('!m', $selectedMonth)->format('F') }}
                            {{ $selectedYear }}
                        </h3>
                        <p class="text-sm text-slate-400 mt-0.5">
                            {{ $reservations->count() }} confirmed reservation(s)
                        </p>
                    </div>  

                    <a href="{{ route('admin.reports.pdf', ['month' => $selectedMonth, 'year' => $selectedYear]) }}"
                       class="px-4 py-2 text-sm rounded-lg
       bg-[#C9A84C] text-[#1A0F2E] border border-[#C9A84C]
       hover:bg-[#E8C97A] hover:border-[#E8C97A] transition">
                        Export PDF
                    </a>
                </div>

                <!-- Table -->
                <table class="w-full text-sm">
                    <thead class="border-b border-slate-700/50 bg-[#0B1220]">
                        <tr class="text-slate-400 text-xs uppercase tracking-wide">
                            <th class="px-5 py-3 text-left">#</th>
                            <th class="px-5 py-3 text-left">Ref</th>
                            <th class="px-5 py-3 text-left">Guest</th>
                            <th class="px-5 py-3 text-left">Room</th>
                            <th class="px-5 py-3 text-left">Check-in</th>
                            <th class="px-5 py-3 text-left">Check-out</th>
                            <th class="px-5 py-3 text-left">Nights</th>
                            <th class="px-5 py-3 text-left">Amount</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-700/50">
                        @forelse($reservations as $i => $r)
                        <tr class="hover:bg-slate-800/40 transition">

                            <td class="px-5 py-4 text-slate-500">{{ $i + 1 }}</td>

                            <td class="px-5 py-4 font-mono text-xs text-slate-400">
                                {{ $r->booking_ref }}
                            </td>

                            <td class="px-5 py-4 text-slate-200">{{ $r->user->name }}</td>

                            <td class="px-5 py-4 text-slate-400">{{ $r->room->name }}</td>

                            <td class="px-5 py-4 text-slate-400">
                                {{ $r->check_in->format('M j, Y') }}
                            </td>

                            <td class="px-5 py-4 text-slate-400">
                                {{ $r->check_out->format('M j, Y') }}
                            </td>

                            <td class="px-5 py-4 text-slate-400">{{ $r->nights }}</td>

                            <td class="px-5 py-4 text-slate-200 font-medium">
                                PHP {{ number_format($r->total_amount, 2) }}
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-slate-500">
                                No confirmed reservations for this period.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                    @if($reservations->count() > 0)
                    <tfoot>
                        <tr class="bg-[#0B1220] border-t border-slate-700/50">
                            <td colspan="7" class="px-5 py-4 text-right text-slate-300 font-semibold">
                                Grand Total
                            </td>
                            <td class="px-5 py-4 text-[#C9A84C] font-bold">
                                PHP {{ number_format($total, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                    @endif
                </table>

            </div>
            @endisset

        </div>
    </div>
</x-app-layout>