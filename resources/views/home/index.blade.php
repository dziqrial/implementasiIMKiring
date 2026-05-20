@extends('layouts.app')
@section('title', 'Home')

@section('content')

{{-- =========================================================
     TOP HEADER
     ========================================================= --}}
<header class="bg-[#3B2F2F] px-4 py-3 flex items-center justify-between sticky top-0 z-30">

    {{-- Hamburger menu --}}
    <button class="w-9 h-9 flex items-center justify-center text-white rounded-lg active:bg-white/10 transition-colors"
            aria-label="Open menu">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    {{-- Logo --}}
    <span class="text-[#C49A2A] font-bold text-lg tracking-wide select-none">BeanBelt</span>

    {{-- Profile / avatar --}}
    @auth
        <a href="/profile"
           class="w-9 h-9 rounded-full bg-[#5C4A32] flex items-center justify-center overflow-hidden border-2 border-[#C49A2A] active:scale-95 transition-transform">
            @if(auth()->user()->avatar)
                <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                     alt="{{ auth()->user()->name }}"
                     class="w-full h-full object-cover">
            @else
                <span class="text-[#C49A2A] font-bold text-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
            @endif
        </a>
    @else
        <a href="/sign-in"
           class="w-9 h-9 flex items-center justify-center text-white rounded-lg active:bg-white/10 transition-colors"
           aria-label="Sign in">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </a>
    @endguest
</header>

{{-- =========================================================
     ACTIVE ORDER BANNER (auth only, when order is active)
     ========================================================= --}}
@auth
    @if($activeOrder)
        @php
            $pickupTime = $activeOrder->pickup_time
                ? $activeOrder->pickup_time->format('H:i')
                : '--:--';
        @endphp
        <div class="mx-4 mt-3">
            <div class="bg-[#C49A2A] rounded-xl px-4 py-2.5 flex items-center justify-between shadow-md">
                <div class="flex items-center gap-2 min-w-0">
                    {{-- Pulsing dot --}}
                    <span class="relative flex h-2.5 w-2.5 flex-shrink-0">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-white"></span>
                    </span>
                    <p class="text-white text-xs font-semibold truncate">
                        {{ $activeOrder->store->name }} &mdash; Pick up at {{ $pickupTime }}
                    </p>
                </div>
                <a href="/order/{{ $activeOrder->id }}/status"
                   class="flex-shrink-0 ml-2 bg-white text-[#C49A2A] text-xs font-bold px-3 py-1 rounded-full whitespace-nowrap active:scale-95 transition-transform">
                    See Status
                </a>
            </div>
        </div>
    @endif
@endauth

{{-- =========================================================
     HERO SECTION — two side-by-side cards
     ========================================================= --}}
<section class="grid grid-cols-2 gap-3 mx-4 mt-4">

    {{-- LEFT CARD --}}
    @auth
        <div class="bg-[#F5F0E8] border border-[#E0D8CC] rounded-2xl p-4 flex flex-col justify-between shadow-sm">
            <div>
                <p class="text-[#7A6A5A] text-xs font-medium uppercase tracking-wide mb-1">Welcome back</p>
                <h2 class="text-[#3B2F2F] font-bold text-base leading-snug">
                    Hello,<br>{{ explode(' ', auth()->user()->name)[0] }}!
                </h2>
                <p class="text-[#7A6A5A] text-xs mt-2 leading-relaxed">
                    What would you like to drink today?
                </p>
            </div>
            {{-- Coffee cup illustration --}}
            <div class="mt-3 flex justify-center">
                <svg class="w-12 h-12 text-[#C49A2A] opacity-70" viewBox="0 0 64 64" fill="none">
                    <path d="M12 20h32l-4 28H16L12 20z" fill="#C49A2A" fill-opacity="0.2"
                          stroke="#C49A2A" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M44 24h4a6 6 0 010 12h-4" stroke="#C49A2A" stroke-width="2" stroke-linecap="round"/>
                    <path d="M20 12c0-3 3-3 3-6M28 12c0-3 3-3 3-6M36 12c0-3 3-3 3-6"
                          stroke="#C49A2A" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
        </div>
    @else
        <div class="bg-[#F5F0E8] border border-[#E0D8CC] rounded-2xl p-4 flex flex-col justify-between shadow-sm">
            <div>
                <h2 class="text-[#3B2F2F] font-bold text-sm leading-snug">
                    Hello! enjoy your day with our coffee.
                </h2>
                <a href="/stores"
                   class="mt-3 inline-block border border-[#C49A2A] text-[#C49A2A] text-xs font-semibold px-3 py-1.5 rounded-full active:scale-95 transition-transform">
                    Find Store
                </a>
            </div>
            <div class="mt-2 flex justify-center">
                <svg class="w-12 h-12 text-[#C49A2A] opacity-70" viewBox="0 0 64 64" fill="none">
                    <path d="M12 20h32l-4 28H16L12 20z" fill="#C49A2A" fill-opacity="0.2"
                          stroke="#C49A2A" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M44 24h4a6 6 0 010 12h-4" stroke="#C49A2A" stroke-width="2" stroke-linecap="round"/>
                    <path d="M20 12c0-3 3-3 3-6M28 12c0-3 3-3 3-6M36 12c0-3 3-3 3-6"
                          stroke="#C49A2A" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
        </div>
    @endauth

    {{-- RIGHT CARD --}}
    @auth
        @php
            $loyaltyCard  = auth()->user()->loyaltyCard;
            $totalBeans   = $loyaltyCard?->total_beans ?? 0;
            $progress     = $totalBeans % 5;          // filled slots 0-4
            $moreNeeded   = 5 - $progress;
        @endphp
        <div class="bg-[#3B2F2F] rounded-2xl p-4 flex flex-col justify-between shadow-md">
            <div>
                <p class="text-gray-400 text-[10px] font-medium uppercase tracking-wide">Loyalty</p>
                <p class="text-white text-xs mt-1 leading-snug font-medium">
                    @if($moreNeeded === 0)
                        <span class="text-[#4CAF77]">Free drink ready!</span>
                    @else
                        Collect
                        <span class="text-[#C49A2A] font-bold">{{ $moreNeeded }}</span>
                        more {{ Str::plural('bean', $moreNeeded) }}
                    @endif
                </p>
            </div>

            {{-- Bean icons (5 slots) --}}
            <div class="flex items-center gap-1 my-3">
                @for($i = 0; $i < 5; $i++)
                    @if($i < $progress)
                        <div class="flex-1 h-6 bg-[#C49A2A] rounded-full flex items-center justify-center">
                            <svg class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M2 21v-2h2V5c0-.55.196-1.02.588-1.413A1.926 1.926 0 0 1 6 3h12c.55 0 1.02.196 1.413.588C19.804 3.98 20 4.45 20 5v14h2v2H2zm4-2h12V5H6v14z"/>
                            </svg>
                        </div>
                    @else
                        <div class="flex-1 h-6 border border-[#5C4A32] bg-[#4A3828] rounded-full opacity-40"></div>
                    @endif
                @endfor
            </div>

            <a href="/menu"
               class="block w-full text-center bg-[#C49A2A] text-white text-xs font-bold py-2 rounded-full active:scale-95 transition-transform">
                Order Now
            </a>
        </div>
    @else
        <div class="bg-[#3B2F2F] rounded-2xl p-4 flex flex-col justify-between shadow-md">
            <div>
                <p class="text-gray-400 text-[10px] font-medium uppercase tracking-wide mb-1">Loyalty Program</p>
                <p class="text-white text-xs leading-relaxed">
                    Collect your benefit by Pay &amp; Pick-up
                </p>
            </div>
            {{-- Decorative beans --}}
            <div class="flex gap-1 my-3">
                @for($i = 0; $i < 5; $i++)
                    <div class="flex-1 h-5 border border-[#5C4A32] bg-[#4A3828] rounded-full opacity-40"></div>
                @endfor
            </div>
            <a href="/sign-up"
               class="block w-full text-center bg-[#C49A2A] text-white text-xs font-bold py-2 rounded-full active:scale-95 transition-transform">
                Join Now
            </a>
        </div>
    @endauth

</section>

{{-- =========================================================
     PROMOTIONS CAROUSEL
     ========================================================= --}}
<section class="mt-6 mx-4">

    <div class="flex items-center justify-between mb-3">
        <h2 class="text-[#3B2F2F] font-bold text-base">Promotions</h2>
        <span class="text-[#7A6A5A] text-xs">{{ $promotions->count() }} active</span>
    </div>

    @if($promotions->isNotEmpty())
        {{-- Scrollable cards --}}
        <div class="flex overflow-x-auto no-scrollbar gap-3 snap-x snap-mandatory pb-2"
             id="promoCarousel">
            @foreach($promotions as $promo)
                <div class="snap-start flex-shrink-0 w-[240px] bg-[#5C4A32] rounded-2xl p-4 text-white relative overflow-hidden">
                    {{-- Decorative circle --}}
                    <div class="absolute -top-6 -right-6 w-24 h-24 bg-white/5 rounded-full"></div>
                    <div class="absolute -bottom-4 -right-2 w-16 h-16 bg-white/5 rounded-full"></div>

                    @if($promo->image)
                        <div class="w-full h-24 mb-3 rounded-xl overflow-hidden">
                            <img src="{{ asset('storage/' . $promo->image) }}"
                                 alt="{{ $promo->title }}"
                                 class="w-full h-full object-cover">
                        </div>
                    @else
                        <div class="w-full h-20 mb-3 bg-white/10 rounded-xl flex items-center justify-center">
                            <svg class="w-8 h-8 text-[#C49A2A] opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 14.25l6-6m4.5-3.493V21.75l-6.75-3.375-6.75 3.375-6.75-3.375V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185z"/>
                            </svg>
                        </div>
                    @endif

                    <h3 class="font-bold text-sm leading-snug line-clamp-2 mb-1">{{ $promo->title }}</h3>
                    @if($promo->description)
                        <p class="text-gray-300 text-[11px] leading-relaxed line-clamp-2 mb-2">
                            {{ $promo->description }}
                        </p>
                    @endif
                    <div class="flex items-center gap-1 text-[#C49A2A] text-[10px] font-medium">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ \Carbon\Carbon::parse($promo->start_date)->format('d M') }}
                        &ndash;
                        {{ \Carbon\Carbon::parse($promo->end_date)->format('d M Y') }}
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Dots indicator --}}
        @if($promotions->count() > 1)
            <div class="flex justify-center gap-1.5 mt-3" id="promoDots">
                @foreach($promotions as $idx => $promo)
                    <button
                        data-index="{{ $idx }}"
                        onclick="scrollPromoTo({{ $idx }})"
                        class="promo-dot h-1.5 rounded-full transition-all duration-300 {{ $loop->first ? 'w-4 bg-[#C49A2A]' : 'w-1.5 bg-[#D6D0C8]' }}"
                        aria-label="Promotion {{ $idx + 1 }}">
                    </button>
                @endforeach
            </div>
        @endif
    @else
        <div class="bg-[#EDE7DC] rounded-2xl p-6 text-center">
            <svg class="w-8 h-8 text-[#7A6A5A] mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/>
            </svg>
            <p class="text-[#7A6A5A] text-sm">No promotions right now</p>
        </div>
    @endif

</section>

{{-- =========================================================
     MENU PREVIEW SECTION
     ========================================================= --}}
<section class="mt-6 mx-4 mb-6">

    <div class="flex items-center justify-between mb-3">
        <h2 class="text-[#3B2F2F] font-bold text-base">Menu</h2>
        <a href="/menu" class="text-[#C49A2A] text-xs font-semibold active:scale-95 transition-transform">
            See all →
        </a>
    </div>

    @if($recommendedProducts->isNotEmpty())
        <div class="grid grid-cols-3 gap-3">
            @foreach($recommendedProducts as $product)
                <a href="/menu/{{ $product->slug }}"
                   class="block bg-white rounded-xl overflow-hidden shadow-sm active:scale-95 transition-transform">
                    {{-- Product image --}}
                    <div class="aspect-square bg-[#F5F0E8] flex items-center justify-center overflow-hidden relative">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover"
                                 loading="lazy">
                        @else
                            <div class="w-10 h-10 text-[#C49A2A] opacity-60">
                                <svg viewBox="0 0 64 64" fill="none">
                                    <path d="M12 20h32l-4 28H16L12 20z" fill="#C49A2A" fill-opacity="0.15"
                                          stroke="#C49A2A" stroke-width="2" stroke-linejoin="round"/>
                                    <path d="M44 24h4a6 6 0 010 12h-4" stroke="#C49A2A" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </div>
                        @endif
                        @if($product->is_recommended)
                            <span class="absolute top-1 left-1 bg-[#C49A2A] text-white text-[8px] font-bold px-1.5 py-0.5 rounded-full">
                                Hot
                            </span>
                        @endif
                    </div>
                    {{-- Info --}}
                    <div class="p-2">
                        <p class="text-[#1A1A1A] text-[10px] font-semibold leading-tight line-clamp-2">
                            {{ $product->name }}
                        </p>
                        <p class="text-[#C49A2A] text-[10px] font-bold mt-1">
                            ฿{{ number_format($product->base_price, 0) }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="bg-[#EDE7DC] rounded-2xl p-6 text-center">
            <p class="text-[#7A6A5A] text-sm">Menu coming soon</p>
        </div>
    @endif

</section>

{{-- Carousel dot + scroll JS --}}
@push('scripts')
<script>
(function () {
    const carousel = document.getElementById('promoCarousel');
    const dots = document.querySelectorAll('.promo-dot');

    if (!carousel || dots.length === 0) return;

    // Scroll carousel to a given card index
    window.scrollPromoTo = function (index) {
        const card = carousel.children[index];
        if (!card) return;
        carousel.scrollTo({ left: card.offsetLeft, behavior: 'smooth' });
    };

    // Update dots on scroll
    carousel.addEventListener('scroll', () => {
        const cardWidth = carousel.children[0]?.offsetWidth ?? 240;
        const activeIndex = Math.round(carousel.scrollLeft / (cardWidth + 12));
        dots.forEach((dot, i) => {
            if (i === activeIndex) {
                dot.classList.remove('w-1.5', 'bg-[#D6D0C8]');
                dot.classList.add('w-4', 'bg-[#C49A2A]');
            } else {
                dot.classList.remove('w-4', 'bg-[#C49A2A]');
                dot.classList.add('w-1.5', 'bg-[#D6D0C8]');
            }
        });
    }, { passive: true });
})();
</script>
@endpush

@endsection
