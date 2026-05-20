@props(['user', 'loyaltyCard'])

@php
    $totalBeans   = $loyaltyCard?->total_beans ?? 0;
    $progress     = $totalBeans % 5;          // 0-4 filled beans in current cycle
    $moreNeeded   = 5 - $progress;
    $freeDrinks   = $loyaltyCard?->free_drinks_claimed ?? 0;
@endphp

<div class="bg-[#3B2F2F] rounded-2xl p-4 text-white">

    {{-- Header row --}}
    <div class="flex items-center justify-between mb-3">
        <div>
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wide">Loyalty Card</p>
            <p class="text-base font-bold mt-0.5">{{ $user->name }}</p>
        </div>
        <div class="text-right">
            <p class="text-xs text-gray-400">Total Beans</p>
            <p class="text-xl font-bold text-[#C49A2A]">{{ $totalBeans }}</p>
        </div>
    </div>

    {{-- Bean tracker (5 slots) --}}
    <div class="flex items-center gap-2 mb-3">
        @for($i = 0; $i < 5; $i++)
            @if($i < $progress)
                {{-- Filled bean --}}
                <div class="flex-1 flex flex-col items-center gap-0.5">
                    <div class="w-9 h-9 rounded-full bg-[#C49A2A] flex items-center justify-center shadow-md">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M2 21v-2h2V5c0-.55.196-1.02.588-1.413A1.926 1.926 0 0 1 6 3h12c.55 0 1.02.196 1.413.588C19.804 3.98 20 4.45 20 5v14h2v2H2zm4-2h12V5H6v14zm2-2h3v-5H8v5zm5 0h3v-5h-3v5zM8 9h3V7H8v2zm5 0h3V7h-3v2z"/>
                        </svg>
                    </div>
                </div>
            @else
                {{-- Empty bean slot --}}
                <div class="flex-1 flex flex-col items-center gap-0.5">
                    <div class="w-9 h-9 rounded-full border-2 border-[#5C4A32] bg-[#4A3828] flex items-center justify-center opacity-50">
                        <svg class="w-5 h-5 text-gray-500" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M2 21v-2h2V5c0-.55.196-1.02.588-1.413A1.926 1.926 0 0 1 6 3h12c.55 0 1.02.196 1.413.588C19.804 3.98 20 4.45 20 5v14h2v2H2zm4-2h12V5H6v14zm2-2h3v-5H8v5zm5 0h3v-5h-3v5zM8 9h3V7H8v2zm5 0h3V7h-3v2z"/>
                        </svg>
                    </div>
                </div>
            @endif
        @endfor
    </div>

    {{-- Progress bar --}}
    <div class="w-full bg-[#5C4A32] rounded-full h-1.5 mb-3">
        <div class="bg-[#C49A2A] h-1.5 rounded-full transition-all duration-500"
             style="width: {{ ($progress / 5) * 100 }}%"></div>
    </div>

    {{-- Status text --}}
    <div class="flex items-center justify-between">
        <p class="text-xs text-gray-300">
            @if($moreNeeded === 0)
                <span class="text-[#4CAF77] font-semibold">You have a free drink ready!</span>
            @else
                Collect <span class="text-[#C49A2A] font-bold">{{ $moreNeeded }}</span> more
                {{ Str::plural('bean', $moreNeeded) }} for 1 free drink
            @endif
        </p>
        <a href="/order/basket"
           class="bg-[#C49A2A] text-white text-xs font-semibold px-3 py-1.5 rounded-full hover:bg-[#b08820] transition-colors active:scale-95 transform">
            Order Now
        </a>
    </div>
</div>
