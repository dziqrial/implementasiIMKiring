@props(['product'])

<a href="/menu/{{ $product->slug }}"
   class="block bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-200 active:scale-95 transform transition-transform">

    {{-- Product Image --}}
    <div class="relative w-full aspect-square bg-[#F5F0E8] flex items-center justify-center overflow-hidden">
        @if($product->image)
            <img
                src="{{ asset('storage/' . $product->image) }}"
                alt="{{ $product->name }}"
                class="w-full h-full object-cover"
                loading="lazy"
            >
        @else
            {{-- Placeholder coffee icon --}}
            <div class="w-16 h-16 text-[#C49A2A] opacity-60">
                <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 20h32l-4 28H16L12 20z" fill="#C49A2A" fill-opacity="0.15" stroke="#C49A2A" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M44 24h4a6 6 0 010 12h-4" stroke="#C49A2A" stroke-width="2" stroke-linecap="round"/>
                    <path d="M20 12c0-3 3-3 3-6M28 12c0-3 3-3 3-6M36 12c0-3 3-3 3-6" stroke="#C49A2A" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
        @endif

        {{-- Recommended badge --}}
        @if($product->is_recommended)
            <span class="absolute top-2 left-2 bg-[#C49A2A] text-white text-[9px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wide">
                Popular
            </span>
        @endif

        {{-- Unavailable overlay --}}
        @if(!$product->is_available)
            <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                <span class="bg-black bg-opacity-70 text-white text-[10px] font-semibold px-3 py-1 rounded-full">
                    Unavailable
                </span>
            </div>
        @endif
    </div>

    {{-- Card Body --}}
    <div class="p-3">
        <h3 class="text-[#1A1A1A] text-sm font-semibold leading-tight line-clamp-2 mb-1">
            {{ $product->name }}
        </h3>
        <div class="flex items-center justify-between mt-2">
            <span class="text-[#C49A2A] font-bold text-sm">
                ฿{{ number_format($product->base_price, 0) }}
            </span>
            <div class="w-7 h-7 bg-[#C49A2A] rounded-full flex items-center justify-center flex-shrink-0 shadow-sm">
                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
        </div>
    </div>
</a>
