<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VenueBook — Room & Venue Reservation</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-800 antialiased">

    {{-- Navbar --}}
    <nav class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur border-b border-slate-100">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <span class="text-lg font-bold tracking-widest text-slate-900">VENUEBOOK</span>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('login') }}"
                   class="text-slate-600 hover:text-slate-900 transition">Log in</a>
                <a href="{{ route('register') }}"
                   class="px-4 py-2 bg-slate-900 text-white rounded-lg hover:bg-slate-700 transition">
                    Register
                </a>
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="min-h-screen flex items-center justify-center px-6 pt-24 pb-16">
        <div class="max-w-3xl mx-auto text-center">
            <span class="inline-block text-xs font-semibold tracking-widest text-slate-400
                         uppercase border border-slate-200 px-4 py-1.5 rounded-full mb-6">
                Room & Venue Reservation System
            </span>
            <h1 class="text-5xl sm:text-6xl font-bold text-slate-900 leading-tight mb-6">
                Book your perfect<br>
                <span class="text-slate-400">room with ease.</span>
            </h1>
            <p class="text-lg text-slate-500 mb-10 max-w-xl mx-auto">
                VenueBook makes it simple to browse available rooms, make reservations,
                and manage bookings — all in one clean, modern platform.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}"
                   class="px-8 py-3 bg-slate-900 text-white rounded-xl text-sm font-medium
                          hover:bg-slate-700 transition">
                    Get Started
                </a>
                <a href="{{ route('login') }}"
                   class="px-8 py-3 border border-slate-200 text-slate-700 rounded-xl text-sm
                          font-medium hover:bg-slate-50 transition">
                    Log In
                </a>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="bg-slate-50 py-20 px-6">
        <div class="max-w-5xl mx-auto">
            <h2 class="text-2xl font-bold text-slate-800 text-center mb-12">
                Everything you need
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">

                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
                    <div class="w-10 h-10 bg-slate-900 rounded-xl mb-4"></div>
                    <h3 class="font-semibold text-slate-800 mb-2">Browse Rooms</h3>
                    <p class="text-sm text-slate-500">
                        View all available rooms with details, pricing, and amenities at a glance.
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
                    <div class="w-10 h-10 bg-slate-900 rounded-xl mb-4"></div>
                    <h3 class="font-semibold text-slate-800 mb-2">Instant Booking</h3>
                    <p class="text-sm text-slate-500">
                        Reserve your room in seconds and receive an email confirmation automatically.
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
                    <div class="w-10 h-10 bg-slate-900 rounded-xl mb-4"></div>
                    <h3 class="font-semibold text-slate-800 mb-2">Download Receipts</h3>
                    <p class="text-sm text-slate-500">
                        Get a PDF booking slip for every reservation, anytime from your bookings page.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="py-8 text-center text-xs text-slate-400 border-t border-slate-100">
        &copy; {{ date('Y') }} VenueBook. All rights reserved.
    </footer>

</body>
</html>