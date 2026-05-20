@extends('layouts.app')
@section('title', 'Menu')

@section('content')

@php
    $basketCount    = collect($basket['items'] ?? [])->sum('quantity');
    $basketStore    = $basket['store_id'] ?? null;
    $selectedStore  = $basketStore ? \App\Models\Store::find($basketStore) : null;
@endphp

{{-- =========================================================
     TOP HEADER
     ========================================================= --}}
<header class="bg-[#3B2F2F] px-4 py-3 flex items-center justify-between sticky top-0 z-30">

    {{-- Back arrow --}}
    <a href="/"
       class="w-9 h-9 flex items-center justify-center text-white rounded-lg active:bg-white/10 transition-colors"
       aria-label="Back to home">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>

    {{-- Title --}}
    <span class="text-white font-semibold text-base">Menu</span>

    {{-- Basket icon with count badge --}}
    <a href="/order/basket"
       class="w-9 h-9 flex items-center justify-center text-white rounded-lg active:bg-white/10 transition-colors relative"
       aria-label="View basket">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
        </svg>
        @if($basketCount > 0)
            <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] bg-[#C49A2A] text-white text-[10px] font-bold rounded-full flex items-center justify-center px-1 leading-none">
                {{ $basketCount > 99 ? '99+' : $basketCount }}
            </span>
        @endif
    </a>

</header>

{{-- =========================================================
     FLASH MESSAGES
     ========================================================= --}}
@if(session('success'))
    <div class="mx-4 mt-3 bg-[#4CAF77]/15 border border-[#4CAF77]/30 rounded-xl px-4 py-3 flex items-center gap-2">
        <svg class="w-4 h-4 text-[#4CAF77] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <p class="text-[#3B2F2F] text-sm font-medium">{{ session('success') }}</p>
    </div>
@endif

{{-- =========================================================
     QUICK ACTIONS
     ========================================================= --}}
<div class="flex gap-2 mx-4 mt-4">
    <button class="flex-1 border border-[#C49A2A] text-[#C49A2A] text-xs font-semibold py-2 rounded-full active:scale-95 transition-transform">
        Order Again
    </button>
    <button class="flex-1 border border-[#C49A2A] text-[#C49A2A] text-xs font-semibold py-2 rounded-full active:scale-95 transition-transform">
        Favourite
    </button>
</div>

{{-- =========================================================
     RECOMMENDED — horizontal scroll
     ========================================================= --}}
@if($recommendedProducts->isNotEmpty())
<section class="mt-5 mx-4">
    <div class="flex items-center justify-between mb-3">
        <h2 class="text-[#3B2F2F] font-bold text-sm">Recommended</h2>
    </div>

    <div class="flex overflow-x-auto no-scrollbar gap-3 snap-x snap-mandatory pb-1">
        @foreach($recommendedProducts as $product)
            <a href="/menu/{{ $product->slug }}"
               class="snap-start flex-shrink-0 w-28 block active:scale-95 transition-transform">
                <div class="bg-white rounded-xl overflow-hidden shadow-sm">
                    {{-- Image --}}
                    <div class="w-full aspect-square bg-[#F5F0E8] flex items-center justify-center overflow-hidden relative">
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
                                    <path d="M20 12c0-3 3-3 3-6M28 12c0-3 3-3 3-6" stroke="#C49A2A" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </div>
                        @endif
                        <span class="absolute top-1 left-1 bg-[#C49A2A] text-white text-[8px] font-bold px-1.5 py-0.5 rounded-full uppercase">
                            Top
                        </span>
                    </div>
                    <div class="p-2">
                        <p class="text-[#1A1A1A] text-[10px] font-semibold leading-tight line-clamp-2">
                            {{ $product->name }}
                        </p>
                        <p class="text-[#C49A2A] text-[10px] font-bold mt-1">
                            ฿{{ number_format($product->base_price, 0) }}
                        </p>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif

{{-- =========================================================
     CATEGORY TABS + PRODUCTS GRID
     ========================================================= --}}
@if($categories->isNotEmpty())
<div x-data="{ activeTab: '{{ $categories->first()->slug }}' }" class="mt-5">

    {{-- Sticky category tab pills --}}
    <div class="sticky top-[56px] z-20 bg-[#F5F0E8] pt-1 pb-3 px-4 shadow-[0_2px_8px_rgba(0,0,0,0.06)]">
        <div class="flex overflow-x-auto no-scrollbar gap-2">
            @foreach($categories as $category)
                <button
                    @click="activeTab = '{{ $category->slug }}'"
                    :class="activeTab === '{{ $category->slug }}'
                        ? 'bg-[#C49A2A] text-white shadow-md'
                        : 'bg-white text-[#7A6A5A] border border-gray-200'"
                    class="flex-shrink-0 text-xs font-semibold px-4 py-2 rounded-full transition-all duration-200 active:scale-95">
                    {{ $category->name }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- Product sections per category --}}
    @foreach($categories as $category)
        <section
            x-show="activeTab === '{{ $category->slug }}'"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-1"
            x-transition:enter-end="opacity-100 translate-y-0"
            class="mx-4 mt-4 pb-4">

            @if($category->products->isNotEmpty())
                <p class="text-[#7A6A5A] text-xs font-medium uppercase tracking-wide mb-3">
                    {{ $category->products->count() }} items
                </p>
                <div class="grid grid-cols-3 gap-3">
                    @foreach($category->products as $product)
                        <a href="/menu/{{ $product->slug }}"
                           class="block bg-white rounded-xl overflow-hidden shadow-sm active:scale-95 transition-transform relative">
                            {{-- Product image --}}
                            <div class="aspect-square bg-[#F5F0E8] flex items-center justify-center overflow-hidden">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover"
                                         loading="lazy">
                                @else
                                    <div class="w-8 h-8 text-[#C49A2A] opacity-60">
                                        <svg viewBox="0 0 64 64" fill="none">
                                            <path d="M12 20h32l-4 28H16L12 20z" fill="#C49A2A" fill-opacity="0.15"
                                                  stroke="#C49A2A" stroke-width="2" stroke-linejoin="round"/>
                                            <path d="M44 24h4a6 6 0 010 12h-4" stroke="#C49A2A" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    </div>
                                @endif
                                {{-- Unavailable overlay --}}
                                @if(!$product->is_available)
                                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                                        <span class="bg-black/70 text-white text-[9px] font-semibold px-2 py-0.5 rounded-full">
                                            Unavailable
                                        </span>
                                    </div>
                                @endif
                                {{-- Recommended badge --}}
                                @if($product->is_recommended)
                                    <span class="absolute top-1 left-1 bg-[#C49A2A] text-white text-[8px] font-bold px-1.5 py-0.5 rounded-full uppercase">
                                        Top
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
                <div class="col-span-3 py-8 text-center">
                    <svg class="w-8 h-8 text-[#7A6A5A] opacity-40 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                    </svg>
                    <p class="text-[#7A6A5A] text-xs">No items in this category yet</p>
                </div>
            @endif

        </section>
    @endforeach

</div>
@else
    <div class="mx-4 mt-8 text-center">
        <p class="text-[#7A6A5A] text-sm">Menu is being prepared, check back soon!</p>
    </div>
@endif

{{-- Spacer for sticky bottom bar --}}
<div class="h-24"></div>

{{-- =========================================================
     STICKY BOTTOM BAR (above navbar)
     ========================================================= --}}
<div class="fixed bottom-16 left-1/2 -translate-x-1/2 w-full max-w-[390px] z-20 px-4 pb-2">
    <div class="bg-white rounded-2xl shadow-[0_-2px_20px_rgba(0,0,0,0.12)] px-4 py-3 flex items-center justify-between">

        {{-- Store info --}}
        <div class="flex items-center gap-2 min-w-0">
            <div class="w-8 h-8 bg-[#F5F0E8] rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-[#C49A2A]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-[#7A6A5A] text-[9px] font-medium uppercase tracking-wide">Pick up at</p>
                <p class="text-[#3B2F2F] text-xs font-semibold truncate">
                    {{ $selectedStore ? $selectedStore->name : 'Select a store' }}
                </p>
            </div>
        </div>

        {{-- Basket button --}}
        <a href="/order/basket"
           class="flex items-center gap-2 bg-[#C49A2A] text-white text-xs font-bold px-4 py-2.5 rounded-xl active:scale-95 transition-transform shadow-md flex-shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
            Basket
            @if($basketCount > 0)
                <span class="bg-white text-[#C49A2A] text-[10px] font-extrabold w-5 h-5 rounded-full flex items-center justify-center leading-none">
                    {{ $basketCount }}
                </span>
            @endif
        </a>

    </div>
</div>

@endsection
