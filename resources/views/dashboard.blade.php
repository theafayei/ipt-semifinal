<x-app-layout>
    <x-slot name="header">
        <div class="bg-[#0F172A] border-b border-slate-700/50 px-6 py-4">
            <h2 class="text-lg font-semibold text-slate-200 tracking-wide">
                {{ __('Dashboard') }}
            </h2>
            <div class="w-8 h-[2px] bg-[#C9A84C] mt-2 opacity-70"></div>
        </div>
    </x-slot>

    <div class="py-12 bg-[#0F172A] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-[#111827] border border-slate-700/50 rounded-xl shadow-sm">
                <div class="p-6 text-slate-300">
                    {{ __("You're logged in!") }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>