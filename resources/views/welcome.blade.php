<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VenueBook — Room & Venue Reservation</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500&display=swap');
        .font-serif-display { font-family: 'Cormorant Garamond', serif; }
        .font-sans-body     { font-family: 'Jost', sans-serif; }
        .hero-bg {
            background-image: url('https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=1800&q=80');
            background-size: cover;
            background-position: center;
        }
        .gold-divider {
            width: 50px;
            height: 1px;
            background-color: #C9A84C;
            opacity: 0.7;
            margin: 0 auto;
        }
    </style>
</head>
<body class="font-sans-body bg-[#1A0F2E] text-white overflow-x-hidden">

    {{-- ── HERO ── --}}
    <section class="relative min-h-screen flex flex-col hero-bg">

        {{-- Overlay --}}
        <div class="absolute inset-0 bg-gradient-to-b from-[#1A0F2E]/75 via-[#1A0F2E]/55 to-[#1A0F2E]/90"></div>

        {{-- Navbar --}}
        <nav class="relative z-10 flex justify-between items-center px-8 md:px-16 py-7
                    border-b border-[#C9A84C]/20">
            <div class="flex flex-col gap-0.5">
                <span class="font-serif-display text-xl font-semibold tracking-[6px] uppercase text-white">
                    VenueBook
                </span>
                <span class="text-[9px] tracking-[4px] uppercase font-light text-[#C9A84C]">
                    Luxury Reservations
                </span>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}"
                   class="text-[11px] tracking-[1.5px] uppercase text-white/70
                          px-5 py-2.5 border border-transparent
                          hover:border-[#C9A84C]/40 hover:text-white transition-all duration-200">
                    Log In
                </a>
                <a href="{{ route('register') }}"
                   class="text-[11px] tracking-[1.5px] uppercase font-medium
                          px-5 py-2.5 bg-[#C9A84C] text-[#1A0F2E]
                          border border-[#C9A84C]
                          hover:bg-[#E8C97A] hover:border-[#E8C97A] transition-all duration-200">
                    Reserve Now
                </a>
            </div>
        </nav>

        {{-- Hero Content --}}
        <div class="relative z-10 flex-1 flex flex-col justify-center items-center
                    text-center px-6 py-20 md:py-28">

            <p class="text-[10px] tracking-[5px] uppercase text-[#C9A84C] font-light mb-6">
                &mdash; Welcome to VenueBook &mdash;
            </p>

            <h1 class="font-serif-display font-light leading-[1.05] tracking-wide
                       text-5xl sm:text-6xl md:text-7xl lg:text-8xl text-white mb-3">
                Where Every Stay<br>
                Becomes <em class="italic text-[#E8C97A]">Memorable</em>
            </h1>

            <div class="gold-divider mt-7 mb-7"></div>

            <p class="text-sm font-light text-white/70 tracking-wide
                      max-w-sm leading-loose mb-12">
                Browse our curated selection of rooms and venues.
                Reserve with ease, arrive with confidence.
            </p>

            <div class="flex flex-wrap gap-4 justify-center">
                <a href="{{ route('register') }}"
                   class="inline-block px-10 py-4 bg-[#C9A84C] text-[#1A0F2E]
                          text-[11px] font-medium tracking-[2.5px] uppercase
                          border border-[#C9A84C]
                          hover:bg-[#E8C97A] hover:border-[#E8C97A] transition-all duration-200">
                    Get Started
                </a>
                <a href="{{ route('login') }}"
                   class="inline-block px-10 py-4 bg-transparent text-white
                          text-[11px] font-light tracking-[2.5px] uppercase
                          border border-white/40
                          hover:border-[#C9A84C] hover:text-[#E8C97A] transition-all duration-200">
                    Log In
                </a>
            </div>
        </div>

        {{-- Scroll hint --}}
        <div class="relative z-10 text-center pb-9
                    text-[10px] tracking-[3px] uppercase text-[#C9A84C]/50">
            Scroll to explore
        </div>

    </section>

    {{-- ── FEATURES SECTION ── --}}
    <section class="bg-[#1A0F2E] px-8 md:px-16 py-24
                    border-t border-[#C9A84C]/15">

        <div class="text-center mb-16">
            <p class="text-[9px] tracking-[5px] uppercase text-[#C9A84C] font-light mb-4">
                What we offer
            </p>
            <h2 class="font-serif-display text-4xl font-light tracking-wide text-white">
                Everything you need
            </h2>
        </div>

        <div class="max-w-5xl mx-auto grid grid-cols-1 sm:grid-cols-3
                    divide-y sm:divide-y-0 sm:divide-x divide-[#C9A84C]/15
                    border border-[#C9A84C]/15">

            <div class="p-10 flex flex-col gap-4">
                <span class="font-serif-display text-5xl font-light text-[#C9A84C]/20 leading-none">
                    01
                </span>
                <span class="text-[11px] font-medium tracking-[2px] uppercase text-[#E8C97A]">
                    Browse Rooms
                </span>
                <p class="text-sm font-light text-white/50 leading-loose">
                    View all available rooms with full details,
                    pricing, and amenities at a glance.
                </p>
            </div>

            <div class="p-10 flex flex-col gap-4">
                <span class="font-serif-display text-5xl font-light text-[#C9A84C]/20 leading-none">
                    02
                </span>
                <span class="text-[11px] font-medium tracking-[2px] uppercase text-[#E8C97A]">
                    Instant Booking
                </span>
                <p class="text-sm font-light text-white/50 leading-loose">
                    Reserve your room in seconds and receive
                    an email confirmation automatically.
                </p>
            </div>

            <div class="p-10 flex flex-col gap-4">
                <span class="font-serif-display text-5xl font-light text-[#C9A84C]/20 leading-none">
                    03
                </span>
                <span class="text-[11px] font-medium tracking-[2px] uppercase text-[#E8C97A]">
                    Download Receipts
                </span>
                <p class="text-sm font-light text-white/50 leading-loose">
                    Get a PDF booking slip for every reservation,
                    anytime from your bookings page.
                </p>
            </div>

        </div>
    </section>

    {{-- ── FOOTER ── --}}
    <footer class="bg-[#2D1B4E] border-t border-[#C9A84C]/15
                   px-8 md:px-16 py-6
                   flex flex-col sm:flex-row justify-between items-center gap-3">
        <span class="font-serif-display text-base font-semibold tracking-[4px] uppercase text-white">
            VenueBook
        </span>
        <span class="text-[11px] text-white/35 tracking-wide">
            &copy; {{ date('Y') }} IPT2 semi Final.
        </span>
    </footer>

</body>
</html>