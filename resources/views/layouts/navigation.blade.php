<nav x-data="{ open: false }" class="bg-[#0F172A] border-b border-slate-700/50">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex">

                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-slate-200" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                        class="text-slate-300 hover:text-white transition duration-200">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if(auth()->user()->isAdmin())
                        <x-nav-link :href="route('admin.rooms.index')" :active="request()->routeIs('admin.rooms.*')"
                            class="text-slate-300 hover:text-white transition duration-200">
                            Rooms
                        </x-nav-link>

                        <x-nav-link :href="route('admin.reservations.index')" :active="request()->routeIs('admin.reservations.*')"
                            class="text-slate-300 hover:text-white transition duration-200">
                            Reservations
                        </x-nav-link>

                        <x-nav-link :href="route('admin.reports')" :active="request()->routeIs('admin.reports*')"
                            class="text-slate-300 hover:text-white transition duration-200">
                            Reports
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('rooms.browse')" :active="request()->routeIs('rooms.browse')"
                            class="text-slate-300 hover:text-white transition duration-200">
                            Browse Rooms
                        </x-nav-link>

                        <x-nav-link :href="route('reservations.my')" :active="request()->routeIs('reservations.my')"
                            class="text-slate-300 hover:text-white transition duration-200">
                            My Bookings
                        </x-nav-link>
                    @endif

                </div>
            </div>

            <!-- User Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-md
                                       text-slate-300 bg-[#111827] border border-slate-700/50
                                       hover:border-[#C9A84C]/40 hover:text-white
                                       transition duration-200">

                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>

                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="bg-[#111827] border border-slate-700/50 rounded-lg shadow-lg">

                            <x-dropdown-link :href="route('profile.edit')" class="text-slate-300 hover:bg-slate-800 hover:text-white">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    class="text-slate-300 hover:bg-slate-800 hover:text-white"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>

                        </div>
                    </x-slot>

                </x-dropdown>
            </div>

            <!-- Mobile Button -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md
                           text-slate-400 hover:text-white hover:bg-slate-800
                           transition duration-200">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }"
                              class="inline-flex"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }"
                              class="hidden"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Responsive Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#0F172A] border-t border-slate-700/50">

        <div class="pt-2 pb-3 space-y-1">

            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                class="text-slate-300 hover:text-white">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if(auth()->user()->isAdmin())
                <x-responsive-nav-link :href="route('admin.rooms.index')" :active="request()->routeIs('admin.rooms.*')"
                    class="text-slate-300 hover:text-white">
                    Rooms
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('admin.reservations.index')" :active="request()->routeIs('admin.reservations.*')"
                    class="text-slate-300 hover:text-white">
                    Reservations
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('admin.reports')" :active="request()->routeIs('admin.reports*')"
                    class="text-slate-300 hover:text-white">
                    Reports
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('rooms.browse')" :active="request()->routeIs('rooms.browse')"
                    class="text-slate-300 hover:text-white">
                    Browse Rooms
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('reservations.my')" :active="request()->routeIs('reservations.my')"
                    class="text-slate-300 hover:text-white">
                    My Bookings
                </x-responsive-nav-link>
            @endif

        </div>

        <!-- User Info -->
        <div class="pt-4 pb-1 border-t border-slate-700/50">
            <div class="px-4">
                <div class="font-medium text-base text-slate-200">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-slate-400">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">

                <x-responsive-nav-link :href="route('profile.edit')" class="text-slate-300 hover:text-white">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        class="text-slate-300 hover:text-white"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>

            </div>
        </div>

    </div>
</nav>