@extends('layouts.app')
@section('title', $product->name)

@section('content')

@php
    // ---------------------------------------------------------------
    // Prepare customization groups for Alpine.js
    // ---------------------------------------------------------------
    $sizeOptions      = $customizationGroups->get('size',      collect())->values();
    $sweetnessOptions = $customizationGroups->get('sweetness', collect())->values();
    $shotOptions      = $customizationGroups->get('shot',      collect())->values();
    $syrupOptions     = $customizationGroups->get('syrup',     collect())->values();
    $milkOptions      = $customizationGroups->get('milk',      collect())->values();
    $toppingOptions   = $customizationGroups->get('topping',   collect())->values();

    // Default index = first item that has is_default=true, fallback to 0
    $defaultSizeIdx = $sizeOptions->search(fn($c) => $c->is_default) ?: 0;
    $defaultSweetIdx = $sweetnessOptions->search(fn($c) => $c->is_default) ?: 0;
    $defaultShotIdx  = $shotOptions->search(fn($c) => $c->is_default) ?: 0;
    $defaultSyrupIdx = $syrupOptions->search(fn($c) => $c->is_default) ?: 0;
    $defaultMilkIdx  = $milkOptions->search(fn($c) => $c->is_default) ?: 0;
    $defaultToppingIdx = $toppingOptions->search(fn($c) => $c->is_default) ?: 0;
@endphp

{{-- =========================================================
     ALPINE.JS DATA CONTROLLER
     Pass all customization data as JSON so Alpine can compute
     the real-time price without PHP round-trips.
     ========================================================= --}}
<div
    x-data="productDetail({
        basePrice: {{ (float) $product->base_price }},
        sizes:     {{ $sizeOptions->map(fn($c) => ['label' => $c->label, 'price_add' => (float)$c->price_add])->toJson() }},
        sweetness: {{ $sweetnessOptions->map(fn($c) => ['label' => $c->label, 'price_add' => (float)$c->price_add])->toJson() }},
        shots:     {{ $shotOptions->map(fn($c) => ['label' => $c->label, 'price_add' => (float)$c->price_add])->toJson() }},
        syrups:    {{ $syrupOptions->map(fn($c) => ['label' => $c->label, 'price_add' => (float)$c->price_add])->toJson() }},
        milks:     {{ $milkOptions->map(fn($c) => ['label' => $c->label, 'price_add' => (float)$c->price_add])->toJson() }},
        toppings:  {{ $toppingOptions->map(fn($c) => ['label' => $c->label, 'price_add' => (float)$c->price_add])->toJson() }},
        defaultSizeIdx:    {{ $defaultSizeIdx }},
        defaultSweetIdx:   {{ $defaultSweetIdx }},
        defaultShotIdx:    {{ $defaultShotIdx }},
        defaultSyrupIdx:   {{ $defaultSyrupIdx }},
        defaultMilkIdx:    {{ $defaultMilkIdx }},
        defaultToppingIdx: {{ $defaultToppingIdx }}
    })"
    class="min-h-screen">

    {{-- =====================================================
         SECTION 1: INFO — dark full-screen product showcase
         ===================================================== --}}
    <section class="relative bg-[#3B2F2F] min-h-screen flex flex-col">

        {{-- Back button --}}
        <div class="absolute top-0 left-0 right-0 z-10 px-4 pt-4 flex items-center justify-between">
            <a href="/menu"
               class="w-10 h-10 bg-white/10 backdrop-blur-sm rounded-full flex items-center justify-center text-white active:scale-95 transition-transform"
               aria-label="Back to menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            {{-- Category label --}}
            @if($product->category)
                <span class="bg-white/10 backdrop-blur-sm text-white text-xs font-medium px-3 py-1.5 rounded-full">
                    {{ $product->category->name }}
                </span>
            @endif
        </div>

        {{-- Product image — large centered circle --}}
        <div class="flex-1 flex flex-col items-center justify-center pt-20 pb-10 px-6">
            <div class="relative">
                {{-- Glow ring --}}
                <div class="absolute inset-0 rounded-full bg-[#C49A2A]/20 blur-2xl scale-125"></div>
                {{-- Image circle --}}
                <div class="relative w-52 h-52 rounded-full bg-[#5C4A32] border-4 border-[#C49A2A]/30 flex items-center justify-center overflow-hidden shadow-[0_8px_32px_rgba(0,0,0,0.4)]">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <svg class="w-24 h-24 text-[#C49A2A] opacity-70" viewBox="0 0 64 64" fill="none">
                            <path d="M12 20h32l-4 28H16L12 20z" fill="#C49A2A" fill-opacity="0.25"
                                  stroke="#C49A2A" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M44 24h4a6 6 0 010 12h-4" stroke="#C49A2A" stroke-width="2" stroke-linecap="round"/>
                            <path d="M20 12c0-3 3-3 3-6M28 12c0-3 3-3 3-6M36 12c0-3 3-3 3-6"
                                  stroke="#C49A2A" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    @endif
                </div>
            </div>

            {{-- Product name --}}
            <h1 class="text-white font-bold text-2xl text-center mt-6 leading-tight px-2">
                {{ $product->name }}
            </h1>

            {{-- Availability badge --}}
            @if(!$product->is_available)
                <span class="mt-2 bg-red-500/20 text-red-300 text-xs font-semibold px-3 py-1 rounded-full border border-red-500/30">
                    Currently Unavailable
                </span>
            @else
                <span class="mt-2 bg-[#4CAF77]/20 text-[#4CAF77] text-xs font-semibold px-3 py-1 rounded-full border border-[#4CAF77]/30">
                    Available
                </span>
            @endif

            {{-- Divider --}}
            <div class="w-16 h-0.5 bg-[#C49A2A]/40 my-5 rounded-full"></div>

            {{-- Description --}}
            @if($product->description)
                <p class="text-white/60 text-sm text-center leading-relaxed max-w-xs">
                    {{ $product->description }}
                </p>
            @else
                <p class="text-white/40 text-sm text-center leading-relaxed max-w-xs italic">
                    Rich, bold, and perfectly crafted to satisfy your coffee craving.
                </p>
            @endif

            {{-- Price preview --}}
            <div class="mt-6 flex items-baseline gap-1">
                <span class="text-[#7A6A5A] text-sm">from</span>
                <span class="text-[#C49A2A] font-bold text-2xl">฿{{ number_format($product->base_price, 0) }}</span>
            </div>

            {{-- Scroll cue --}}
            <div class="mt-8 flex flex-col items-center gap-1 text-white/30 animate-bounce">
                <p class="text-[10px] font-medium uppercase tracking-widest">Order now</p>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </div>

    </section>

    {{-- =====================================================
         SECTION 2: ORDER — customization form
         ===================================================== --}}
    <section class="bg-[#F5F0E8] rounded-t-3xl -mt-6 relative z-10 pb-32">

        {{-- Handle / tab indicator --}}
        <div class="flex justify-center pt-3 pb-5">
            <div class="w-12 h-1 bg-[#D6C8B8] rounded-full"></div>
        </div>

        <form action="{{ route('menu.addToBasket', $product->slug) }}"
              method="POST"
              class="px-4 space-y-5">
            @csrf

            {{-- ── TEMPERATURE TOGGLE ────────────────────────── --}}
            <div>
                <p class="text-[#3B2F2F] text-sm font-bold mb-3">Temperature</p>
                <div class="flex gap-2">
                    <button type="button"
                            @click="temperature = 'hot'"
                            :class="temperature === 'hot'
                                ? 'bg-[#C49A2A] text-white shadow-md'
                                : 'bg-white text-[#7A6A5A] border border-gray-200'"
                            class="flex-1 py-2.5 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 transition-all duration-200 active:scale-95">
                        <span>☕</span>
                        Hot
                    </button>
                    <button type="button"
                            @click="temperature = 'ice'"
                            :class="temperature === 'ice'
                                ? 'bg-[#3B2F2F] text-white shadow-md'
                                : 'bg-white text-[#7A6A5A] border border-gray-200'"
                            class="flex-1 py-2.5 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 transition-all duration-200 active:scale-95">
                        <span>🧊</span>
                        Ice
                    </button>
                </div>
                <input type="hidden" name="temperature" :value="temperature">
            </div>

            {{-- ── SIZE SELECTOR ──────────────────────────────── --}}
            @if($sizeOptions->isNotEmpty())
            <div>
                <p class="text-[#3B2F2F] text-sm font-bold mb-3">Size</p>
                <div class="grid grid-cols-3 gap-2">
                    @foreach($sizeOptions as $idx => $size)
                        <button type="button"
                                @click="selectedSizeIdx = {{ $idx }}"
                                :class="selectedSizeIdx === {{ $idx }}
                                    ? 'bg-[#C49A2A] text-white border-[#C49A2A] shadow-md'
                                    : 'bg-white text-[#3B2F2F] border-gray-200'"
                                class="border-2 rounded-xl py-3 px-2 text-center transition-all duration-200 active:scale-95">
                            {{-- Cup size illustration --}}
                            <div class="flex justify-center mb-1">
                                @if($size->label === 'S')
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" opacity="0.7">
                                        <path d="M7 3h10l-1 11H8L7 3zm0 0H5l1 14h12l1-14H7z"/>
                                    </svg>
                                @elseif($size->label === 'M')
                                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor" opacity="0.7">
                                        <path d="M6 3h12l-1.5 14H7.5L6 3z"/>
                                    </svg>
                                @else
                                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="currentColor" opacity="0.7">
                                        <path d="M5 3h14l-2 15H7L5 3z"/>
                                    </svg>
                                @endif
                            </div>
                            <p class="font-bold text-sm">{{ $size->label }}</p>
                            <p class="text-[10px] font-medium opacity-80">
                                @if((float)$size->price_add === 0.0)
                                    Base
                                @else
                                    +฿{{ number_format($size->price_add, 0) }}
                                @endif
                            </p>
                        </button>
                    @endforeach
                </div>
                {{-- Hidden inputs for selected size --}}
                @foreach($sizeOptions as $idx => $size)
                    <template x-if="selectedSizeIdx === {{ $idx }}">
                        <span>
                            <input type="hidden" name="customizations[{{ $idx }}][type]"      value="size">
                            <input type="hidden" name="customizations[{{ $idx }}][label]"     value="{{ $size->label }}">
                            <input type="hidden" name="customizations[{{ $idx }}][price_add]" value="{{ $size->price_add }}">
                        </span>
                    </template>
                @endforeach
            </div>
            @endif

            {{-- ── SWEETNESS ───────────────────────────────────── --}}
            @if($sweetnessOptions->isNotEmpty())
            <div>
                <p class="text-[#3B2F2F] text-sm font-bold mb-3">Sweetness</p>
                <div class="grid grid-cols-4 gap-2">
                    @foreach($sweetnessOptions as $idx => $sweet)
                        <button type="button"
                                @click="selectedSweetIdx = {{ $idx }}"
                                :class="selectedSweetIdx === {{ $idx }}
                                    ? 'bg-[#C49A2A] text-white border-[#C49A2A] shadow-sm'
                                    : 'bg-white text-[#7A6A5A] border-gray-200'"
                                class="border-2 rounded-xl py-2.5 text-center transition-all duration-200 active:scale-95">
                            {{-- Sugar cube icon --}}
                            <div class="flex justify-center mb-1">
                                <div class="w-4 h-4 rounded-sm"
                                     :class="selectedSweetIdx === {{ $idx }} ? 'bg-white/40' : 'bg-gray-200'"></div>
                            </div>
                            <p class="text-[10px] font-semibold leading-tight">{{ $sweet->label }}</p>
                        </button>
                    @endforeach
                </div>
                {{-- Hidden inputs --}}
                @php $sweetOffset = $sizeOptions->count(); @endphp
                @foreach($sweetnessOptions as $idx => $sweet)
                    <template x-if="selectedSweetIdx === {{ $idx }}">
                        <span>
                            <input type="hidden" name="customizations[{{ $sweetOffset + $idx }}][type]"      value="sweetness">
                            <input type="hidden" name="customizations[{{ $sweetOffset + $idx }}][label]"     value="{{ $sweet->label }}">
                            <input type="hidden" name="customizations[{{ $sweetOffset + $idx }}][price_add]" value="{{ $sweet->price_add }}">
                        </span>
                    </template>
                @endforeach
            </div>
            @endif

            {{-- ── DROPDOWNS: Shot, Syrup, Milk, Topping ─────── --}}
            @php
                $dropdownOffset = $sizeOptions->count() + $sweetnessOptions->count();
                $dropdowns = [
                    ['label' => 'Shot',    'key' => 'shot',    'options' => $shotOptions,    'alpineKey' => 'selectedShotIdx',    'offset' => $dropdownOffset],
                    ['label' => 'Syrup',   'key' => 'syrup',   'options' => $syrupOptions,   'alpineKey' => 'selectedSyrupIdx',   'offset' => $dropdownOffset + $shotOptions->count()],
                    ['label' => 'Milk',    'key' => 'milk',    'options' => $milkOptions,    'alpineKey' => 'selectedMilkIdx',    'offset' => $dropdownOffset + $shotOptions->count() + $syrupOptions->count()],
                    ['label' => 'Topping', 'key' => 'topping', 'options' => $toppingOptions, 'alpineKey' => 'selectedToppingIdx', 'offset' => $dropdownOffset + $shotOptions->count() + $syrupOptions->count() + $milkOptions->count()],
                ];
            @endphp

            @foreach($dropdowns as $dropdown)
                @if($dropdown['options']->isNotEmpty())
                <div>
                    <label class="text-[#3B2F2F] text-sm font-bold mb-2 block">
                        {{ $dropdown['label'] }}
                    </label>
                    <div class="relative">
                        <select
                            x-model.number="{{ $dropdown['alpineKey'] }}"
                            class="w-full appearance-none bg-white border border-gray-200 rounded-xl px-4 py-3 text-sm text-[#3B2F2F] font-medium focus:outline-none focus:border-[#C49A2A] focus:ring-2 focus:ring-[#C49A2A]/20 transition-colors pr-10 cursor-pointer">
                            @foreach($dropdown['options'] as $idx => $opt)
                                <option value="{{ $idx }}">
                                    {{ $opt->label }}
                                    @if((float)$opt->price_add > 0)
                                        (+฿{{ number_format($opt->price_add, 0) }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        {{-- Chevron icon --}}
                        <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center">
                            <svg class="w-4 h-4 text-[#7A6A5A]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                    {{-- Hidden inputs for this dropdown --}}
                    @foreach($dropdown['options'] as $idx => $opt)
                        <template x-if="{{ $dropdown['alpineKey'] }} === {{ $idx }}">
                            <span>
                                <input type="hidden" name="customizations[{{ $dropdown['offset'] + $idx }}][type]"      value="{{ $dropdown['key'] }}">
                                <input type="hidden" name="customizations[{{ $dropdown['offset'] + $idx }}][label]"     value="{{ $opt->label }}">
                                <input type="hidden" name="customizations[{{ $dropdown['offset'] + $idx }}][price_add]" value="{{ $opt->price_add }}">
                            </span>
                        </template>
                    @endforeach
                </div>
                @endif
            @endforeach

            {{-- ── QUANTITY ────────────────────────────────────── --}}
            <div>
                <p class="text-[#3B2F2F] text-sm font-bold mb-3">Quantity</p>
                <div class="flex items-center gap-4">
                    <button type="button"
                            @click="quantity = Math.max(1, quantity - 1)"
                            class="w-10 h-10 rounded-full border-2 border-gray-200 bg-white flex items-center justify-center text-[#3B2F2F] font-bold text-lg active:scale-90 transition-transform">
                        &minus;
                    </button>
                    <span x-text="quantity" class="text-[#3B2F2F] font-bold text-xl w-8 text-center"></span>
                    <button type="button"
                            @click="quantity = Math.min(20, quantity + 1)"
                            class="w-10 h-10 rounded-full border-2 border-[#C49A2A] bg-[#C49A2A] flex items-center justify-center text-white font-bold text-lg active:scale-90 transition-transform">
                        +
                    </button>
                    <input type="hidden" name="quantity" :value="quantity">
                </div>
            </div>

            {{-- ── PRICE SUMMARY ──────────────────────────────── --}}
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-[#7A6A5A] text-sm font-medium">Item price</span>
                    <span class="text-[#3B2F2F] text-sm font-semibold">฿<span x-text="unitPrice.toFixed(0)"></span></span>
                </div>
                <div class="flex items-center justify-between mt-1">
                    <span class="text-[#7A6A5A] text-sm font-medium">Quantity</span>
                    <span class="text-[#3B2F2F] text-sm font-semibold">× <span x-text="quantity"></span></span>
                </div>
                <div class="border-t border-gray-100 mt-3 pt-3 flex items-center justify-between">
                    <span class="text-[#3B2F2F] font-bold text-base">Total</span>
                    <span class="text-[#C49A2A] font-extrabold text-xl">
                        ฿<span x-text="totalPrice.toFixed(0)"></span>
                    </span>
                </div>
            </div>

        </form>
    </section>

    {{-- =========================================================
         STICKY ADD-TO-BASKET BUTTON
         ========================================================= --}}
    <div class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-[390px] z-30 bg-[#F5F0E8] px-4 pt-3 pb-5 shadow-[0_-4px_16px_rgba(0,0,0,0.1)]">
        @if($product->is_available)
            <button
                form="addToBasketForm"
                type="submit"
                @click.prevent="submitForm"
                class="w-full bg-[#C49A2A] text-white font-bold text-base py-4 rounded-2xl shadow-lg active:scale-98 transition-all duration-200 flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                Add to Basket
                <span class="text-white/80 font-semibold text-sm ml-1">
                    ฿<span x-text="totalPrice.toFixed(0)"></span>
                </span>
            </button>
        @else
            <div class="w-full bg-gray-300 text-gray-500 font-bold text-base py-4 rounded-2xl text-center">
                Currently Unavailable
            </div>
        @endif
    </div>

</div>{{-- /x-data --}}

{{-- Hidden form target (submit is triggered by Alpine) --}}
<form id="addToBasketForm"
      action="{{ route('menu.addToBasket', $product->slug) }}"
      method="POST"
      x-ref="theForm"
      class="hidden">
    @csrf
    <input type="hidden" name="temperature"          x-model="temperature">
    <input type="hidden" name="quantity"              x-model="quantity">

    {{-- Size --}}
    @foreach($sizeOptions as $idx => $size)
        <template x-if="selectedSizeIdx === {{ $idx }}">
            <span>
                <input type="hidden" name="customizations[0][type]"      value="size">
                <input type="hidden" name="customizations[0][label]"     value="{{ $size->label }}">
                <input type="hidden" name="customizations[0][price_add]" value="{{ $size->price_add }}">
            </span>
        </template>
    @endforeach

    {{-- Sweetness --}}
    @foreach($sweetnessOptions as $idx => $sweet)
        <template x-if="selectedSweetIdx === {{ $idx }}">
            <span>
                <input type="hidden" name="customizations[1][type]"      value="sweetness">
                <input type="hidden" name="customizations[1][label]"     value="{{ $sweet->label }}">
                <input type="hidden" name="customizations[1][price_add]" value="{{ $sweet->price_add }}">
            </span>
        </template>
    @endforeach

    {{-- Shot --}}
    @foreach($shotOptions as $idx => $shot)
        <template x-if="selectedShotIdx === {{ $idx }}">
            <span>
                <input type="hidden" name="customizations[2][type]"      value="shot">
                <input type="hidden" name="customizations[2][label]"     value="{{ $shot->label }}">
                <input type="hidden" name="customizations[2][price_add]" value="{{ $shot->price_add }}">
            </span>
        </template>
    @endforeach

    {{-- Syrup --}}
    @foreach($syrupOptions as $idx => $syrup)
        <template x-if="selectedSyrupIdx === {{ $idx }}">
            <span>
                <input type="hidden" name="customizations[3][type]"      value="syrup">
                <input type="hidden" name="customizations[3][label]"     value="{{ $syrup->label }}">
                <input type="hidden" name="customizations[3][price_add]" value="{{ $syrup->price_add }}">
            </span>
        </template>
    @endforeach

    {{-- Milk --}}
    @foreach($milkOptions as $idx => $milk)
        <template x-if="selectedMilkIdx === {{ $idx }}">
            <span>
                <input type="hidden" name="customizations[4][type]"      value="milk">
                <input type="hidden" name="customizations[4][label]"     value="{{ $milk->label }}">
                <input type="hidden" name="customizations[4][price_add]" value="{{ $milk->price_add }}">
            </span>
        </template>
    @endforeach

    {{-- Topping --}}
    @foreach($toppingOptions as $idx => $topping)
        <template x-if="selectedToppingIdx === {{ $idx }}">
            <span>
                <input type="hidden" name="customizations[5][type]"      value="topping">
                <input type="hidden" name="customizations[5][label]"     value="{{ $topping->label }}">
                <input type="hidden" name="customizations[5][price_add]" value="{{ $topping->price_add }}">
            </span>
        </template>
    @endforeach
</form>

@push('scripts')
<script>
/**
 * Alpine.js component for the product detail / order form.
 *
 * All price computation happens here in the browser so the UI
 * can display a live total as the user changes options.
 */
function productDetail(config) {
    return {
        // ── State ────────────────────────────────────────────────
        basePrice:          config.basePrice,
        sizes:              config.sizes     || [],
        sweetnessOpts:      config.sweetness || [],
        shotOpts:           config.shots     || [],
        syrupOpts:          config.syrups    || [],
        milkOpts:           config.milks     || [],
        toppingOpts:        config.toppings  || [],

        temperature:        'hot',
        quantity:           1,

        selectedSizeIdx:    config.defaultSizeIdx    || 0,
        selectedSweetIdx:   config.defaultSweetIdx   || 0,
        selectedShotIdx:    config.defaultShotIdx    || 0,
        selectedSyrupIdx:   config.defaultSyrupIdx   || 0,
        selectedMilkIdx:    config.defaultMilkIdx    || 0,
        selectedToppingIdx: config.defaultToppingIdx || 0,

        // ── Computed: unit price (base + all selected add-ons) ──
        get unitPrice() {
            let total = this.basePrice;

            // Size add-on (S=0, M=+15, L=+30 typically)
            if (this.sizes.length > 0) {
                total += (this.sizes[this.selectedSizeIdx]?.price_add ?? 0);
            }
            // Sweetness (usually 0)
            if (this.sweetnessOpts.length > 0) {
                total += (this.sweetnessOpts[this.selectedSweetIdx]?.price_add ?? 0);
            }
            // Shot
            if (this.shotOpts.length > 0) {
                total += (this.shotOpts[this.selectedShotIdx]?.price_add ?? 0);
            }
            // Syrup
            if (this.syrupOpts.length > 0) {
                total += (this.syrupOpts[this.selectedSyrupIdx]?.price_add ?? 0);
            }
            // Milk
            if (this.milkOpts.length > 0) {
                total += (this.milkOpts[this.selectedMilkIdx]?.price_add ?? 0);
            }
            // Topping
            if (this.toppingOpts.length > 0) {
                total += (this.toppingOpts[this.selectedToppingIdx]?.price_add ?? 0);
            }

            return total;
        },

        // ── Computed: total price (unit × quantity) ───────────
        get totalPrice() {
            return this.unitPrice * this.quantity;
        },

        // ── Submit: delegate to the hidden form so all the
        //    x-if'd hidden inputs get rendered before submit ──
        submitForm() {
            this.$nextTick(() => {
                this.$refs.theForm.submit();
            });
        },
    };
}
</script>
@endpush

@endsection
