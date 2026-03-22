<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">Reports</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Filter Form --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 mb-6">
                <form method="GET" action="{{ route('admin.reports') }}"
                      class="flex flex-wrap gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Month</label>
                        <select name="month" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}"
                                    {{ ($selectedMonth ?? now()->month) == $m ? 'selected' : '' }}>
                                    {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Year</label>
                        <input type="number" name="year"
                               value="{{ $selectedYear ?? now()->year }}"
                               min="2020"
                               class="border border-slate-300 rounded-lg px-3 py-2 text-sm w-28">
                    </div>
                    <button type="submit"
                            class="px-5 py-2 bg-slate-900 text-white text-sm rounded-lg hover:bg-slate-700">
                        View Report
                    </button>
                </form>
            </div>

            {{-- Report Table --}}
            @isset($reservations)
            <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">

                {{-- Table Header with Export button --}}
                <div class="flex justify-between items-center px-6 py-4 border-b border-slate-100">
                    <div>
                        <h3 class="font-semibold text-slate-800">
                            {{ DateTime::createFromFormat('!m', $selectedMonth)->format('F') }}
                            {{ $selectedYear }}
                        </h3>
                        <p class="text-sm text-slate-500 mt-0.5">
                            {{ $reservations->count() }} confirmed reservation(s)
                        </p>
                    </div>
                    <a href="{{ route('admin.reports.pdf', ['month' => $selectedMonth, 'year' => $selectedYear]) }}"
                       class="px-4 py-2 bg-slate-900 text-white text-sm rounded-lg hover:bg-slate-700">
                        Export PDF
                    </a>
                </div>

                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="text-left px-5 py-3 text-slate-500 font-medium">#</th>
                            <th class="text-left px-5 py-3 text-slate-500 font-medium">Ref</th>
                            <th class="text-left px-5 py-3 text-slate-500 font-medium">Guest</th>
                            <th class="text-left px-5 py-3 text-slate-500 font-medium">Room</th>
                            <th class="text-left px-5 py-3 text-slate-500 font-medium">Check-in</th>
                            <th class="text-left px-5 py-3 text-slate-500 font-medium">Check-out</th>
                            <th class="text-left px-5 py-3 text-slate-500 font-medium">Nights</th>
                            <th class="text-left px-5 py-3 text-slate-500 font-medium">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($reservations as $i => $r)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 text-slate-400">{{ $i + 1 }}</td>
                            <td class="px-5 py-4 font-mono text-xs text-slate-600">
                                {{ $r->booking_ref }}
                            </td>
                            <td class="px-5 py-4 text-slate-800">{{ $r->user->name }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $r->room->name }}</td>
                            <td class="px-5 py-4 text-slate-600">
                                {{ $r->check_in->format('M j, Y') }}
                            </td>
                            <td class="px-5 py-4 text-slate-600">
                                {{ $r->check_out->format('M j, Y') }}
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $r->nights }}</td>
                            <td class="px-5 py-4 font-medium text-slate-800">
                                PHP {{ number_format($r->total_amount, 2) }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-slate-400">
                                No confirmed reservations for this period.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($reservations->count() > 0)
                    <tfoot>
                        <tr class="bg-slate-900">
                            <td colspan="7" class="px-5 py-4 text-white font-semibold text-right">
                                Grand Total
                            </td>
                            <td class="px-5 py-4 text-white font-bold">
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