@extends('layouts.app')

@section('title', 'Basket')

@section('content')

{{-- Header --}}
<div class="sticky top-0 z-20 bg-[#3B2F2F] text-white flex items-center justify-center px-4 h-14 shadow-md">
    <a href="/menu" class="absolute left-4 text-white hover:text-[#C49A2A] transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h1 class="text-base font-semibold tracking-wide">Your Order</h1>
</div>

{{-- Validation Errors --}}
@if($errors->any())
    <div class="mx-4 mt-3 bg-red-50 border border-red-200 rounded-2xl px-4 py-3">
        @foreach($errors->all() as $error)
            <p class="text-xs text-red-600 leading-relaxed">{{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- Flash Messages --}}
@if(session('success'))
    <div class="mx-4 mt-3 bg-[#4CAF77]/15 border border-[#4CAF77]/30 rounded-xl px-4 py-3 flex items-center gap-2">
        <svg class="w-4 h-4 text-[#4CAF77] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <p class="text-[#3B2F2F] text-sm font-medium">{{ session('success') }}</p>
    </div>
@endif

@php
    $items       = $basket['items'] ?? [];
    $storeId     = $basket['store_id'] ?? null;
    $store       = $storeId ? \App\Models\Store::find($storeId) : null;
    $basketTotal = collect($items)->sum('total_price');
@endphp

{{-- Main form --}}
<form action="/order/checkout" method="POST" id="checkout-form" class="pb-36">
    @csrf

    {{-- ========================
         SECTION: PICK UP AT
         ======================== --}}
    <div class="mx-4 mt-5">
        <p class="text-[10px] font-bold text-[#7A6A5A] uppercase tracking-widest mb-2">Pick up at</p>
        <div class="bg-white rounded-2xl p-4 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 bg-[#F5F0E8] rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-[#C49A2A]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    @if($store)
                        <p class="text-sm font-semibold text-[#1A1A1A] truncate">{{ $store->name }}</p>
                        <p class="text-xs text-[#7A6A5A] truncate">{{ $store->address }}</p>
                    @else
                        <p class="text-sm font-medium text-[#7A6A5A]">No store selected</p>
                    @endif
                </div>
            </div>
            <a href="/order/store"
               class="flex-shrink-0 ml-3 text-xs font-semibold text-[#C49A2A] border border-[#C49A2A] px-3 py-1.5 rounded-full active:scale-95 transition-transform">
                Change
            </a>
        </div>
    </div>

    {{-- ========================
         SECTION: PICK UP TIME
         ======================== --}}
    <div class="mx-4 mt-5">
        <p class="text-[10px] font-bold text-[#7A6A5A] uppercase tracking-widest mb-2">Pick up time</p>
        <div class="bg-white rounded-2xl p-4 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-[#F5F0E8] rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-[#C49A2A]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <input
                    type="datetime-local"
                    name="pickup_time"
                    value="{{ old('pickup_time', now()->addMinutes(20)->format('Y-m-d\TH:i')) }}"
                    class="flex-1 text-sm text-[#1A1A1A] font-medium bg-transparent focus:outline-none focus:ring-2 focus:ring-[#C49A2A] rounded-lg px-1"
                >
            </div>
        </div>
    </div>

    {{-- ========================
         SECTION: ORDER SUMMARY
         ======================== --}}
    <div class="mx-4 mt-5">
        <div class="flex items-center justify-between mb-2">
            <p class="text-[10px] font-bold text-[#7A6A5A] uppercase tracking-widest">Order summary</p>
            <span class="text-xs text-[#7A6A5A]">{{ count($items) }} {{ Str::plural('item', count($items)) }}</span>
        </div>

        @if(count($items) > 0)
            <div class="space-y-3">
                @foreach($items as $index => $item)
                    <div class="bg-white rounded-2xl p-4 shadow-sm">
                        <div class="flex items-start gap-3">
                            {{-- Product image --}}
                            <div class="w-14 h-14 bg-[#F5F0E8] rounded-xl overflow-hidden flex items-center justify-center flex-shrink-0">
                                @if(!empty($item['product_image']))
                                    <img src="{{ asset('storage/' . $item['product_image']) }}"
                                         alt="{{ $item['product_name'] }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <svg class="w-7 h-7 text-[#C49A2A] opacity-50" viewBox="0 0 64 64" fill="none">
                                        <path d="M12 20h32l-4 28H16L12 20z" fill="#C49A2A" fill-opacity="0.15" stroke="#C49A2A" stroke-width="2" stroke-linejoin="round"/>
                                        <path d="M44 24h4a6 6 0 010 12h-4" stroke="#C49A2A" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                @endif
                            </div>

                            {{-- Item details --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-[#1A1A1A] leading-tight">
                                            {{ $item['product_name'] }}
                                        </p>
                                        @if(!empty($item['temperature']))
                                            <span class="inline-block mt-1 text-[9px] font-bold uppercase tracking-wide px-2 py-0.5 rounded-full
                                                {{ $item['temperature'] === 'hot' ? 'bg-orange-100 text-orange-600' : 'bg-blue-100 text-blue-600' }}">
                                                {{ $item['temperature'] }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-sm font-bold text-[#C49A2A] flex-shrink-0">
                                        ฿{{ number_format($item['total_price'], 0) }}
                                    </p>
                                </div>

                                {{-- Customizations --}}
                                @if(!empty($item['customizations']))
                                    <div class="mt-1.5 space-y-0.5">
                                        @foreach($item['customizations'] as $custom)
                                            <p class="text-[10px] text-[#7A6A5A] leading-tight">
                                                {{ ucfirst($custom['type']) }}: {{ $custom['label'] }}
                                                @if(($custom['price_add'] ?? 0) > 0)
                                                    <span class="text-[#C49A2A]">(+฿{{ $custom['price_add'] }})</span>
                                                @endif
                                            </p>
                                        @endforeach
                                    </div>
                                @endif

                                {{-- Quantity + Remove --}}
                                <div class="flex items-center justify-between mt-2.5">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs text-[#7A6A5A]">Qty:</span>
                                        <span class="text-xs font-bold text-[#1A1A1A]">{{ $item['quantity'] }}</span>
                                    </div>
                                    <form action="/order/basket/remove" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="index" value="{{ $index }}">
                                        <button type="submit"
                                            class="text-red-400 text-xs font-medium hover:text-red-600 active:scale-95 transition-all flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl p-8 shadow-sm text-center">
                <div class="w-14 h-14 bg-[#F5F0E8] rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-7 h-7 text-[#C49A2A] opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-[#3B2F2F]">Your basket is empty</p>
                <p class="text-xs text-[#7A6A5A] mt-1">Add items from the menu to get started.</p>
            </div>
        @endif

        {{-- Add item button --}}
        <a href="/menu"
           class="mt-3 flex items-center justify-center gap-2 w-full border border-dashed border-[#C49A2A] text-[#C49A2A] text-sm font-semibold py-3 rounded-2xl active:scale-95 transition-transform">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Add item
        </a>
    </div>

    {{-- ========================
         SECTION: PAYMENT
         ======================== --}}
    <div class="mx-4 mt-5">
        <p class="text-[10px] font-bold text-[#7A6A5A] uppercase tracking-widest mb-2">Payment</p>
        <div class="bg-white rounded-2xl p-4 shadow-sm">
            @if(isset($paymentMethods) && $paymentMethods->count() > 0)
                <select name="payment_method_id"
                    class="w-full text-sm text-[#1A1A1A] bg-transparent focus:outline-none focus:ring-2 focus:ring-[#C49A2A] rounded-lg py-1">
                    <option value="">Select payment method</option>
                    @foreach($paymentMethods as $method)
                        <option value="{{ $method->id }}" {{ old('payment_method_id') == $method->id ? 'selected' : '' }}>
                            @if(in_array($method->type, ['visa', 'mastercard']))
                                {{ strtoupper($method->type) }} •••• {{ $method->card_number_last4 }}
                                @if($method->is_default) (Default) @endif
                            @else
                                {{ ucfirst($method->type) }}
                                @if($method->is_default) (Default) @endif
                            @endif
                        </option>
                    @endforeach
                </select>
                <div class="mt-3 pt-3 border-t border-[#F0E8DC]">
                    <a href="/payment/add" class="text-xs text-[#C49A2A] font-semibold flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        Add payment method
                    </a>
                </div>
            @else
                <div class="flex items-center justify-between">
                    <p class="text-sm text-[#7A6A5A]">No payment methods saved</p>
                    <a href="/payment/add"
                       class="text-xs font-semibold text-[#C49A2A] border border-[#C49A2A] px-3 py-1.5 rounded-full active:scale-95 transition-transform">
                        Add Card
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- ========================
         SECTION: COMMENT
         ======================== --}}
    <div class="mx-4 mt-5">
        <p class="text-[10px] font-bold text-[#7A6A5A] uppercase tracking-widest mb-2">Special requests</p>
        <div class="bg-white rounded-2xl p-4 shadow-sm">
            <textarea
                name="comment"
                rows="3"
                placeholder="Any special requests? (optional)"
                class="w-full text-sm text-[#1A1A1A] placeholder-[#B0A090] bg-transparent resize-none focus:outline-none focus:ring-2 focus:ring-[#C49A2A] rounded-lg"
            >{{ old('comment') }}</textarea>
        </div>
    </div>

    {{-- ========================
         PRICE SUMMARY
         ======================== --}}
    <div class="mx-4 mt-5">
        <div class="bg-white rounded-2xl p-4 shadow-sm space-y-2">
            <div class="flex items-center justify-between">
                <p class="text-sm text-[#7A6A5A]">Subtotal</p>
                <p class="text-sm font-medium text-[#1A1A1A]">฿{{ number_format($basketTotal, 0) }}</p>
            </div>
            <div class="flex items-center justify-between">
                <p class="text-sm text-[#7A6A5A]">Discount</p>
                <p class="text-sm font-medium text-[#4CAF77]">฿0</p>
            </div>
            <div class="h-px bg-[#F0E8DC]"></div>
            <div class="flex items-center justify-between pt-1">
                <p class="text-base font-bold text-[#1A1A1A]">Total</p>
                <p class="text-base font-bold text-[#C49A2A]">฿{{ number_format($basketTotal, 0) }}</p>
            </div>
        </div>
    </div>

</form>

{{-- ========================
     FIXED CHECKOUT BUTTON
     ======================== --}}
<div class="fixed bottom-16 left-1/2 -translate-x-1/2 w-full max-w-[390px] px-4 pb-3 pt-3 bg-gradient-to-t from-[#F5F0E8] via-[#F5F0E8]/90 to-transparent z-30">
    <div class="flex items-center justify-between mb-2 px-1">
        <span class="text-xs text-[#7A6A5A] font-medium">Total</span>
        <span class="text-sm font-bold text-[#C49A2A]">฿{{ number_format($basketTotal, 0) }}</span>
    </div>
    <button
        type="submit"
        form="checkout-form"
        {{ count($items) === 0 ? 'disabled' : '' }}
        class="w-full py-4 bg-[#C49A2A] text-white font-bold text-base rounded-full
               hover:bg-[#b08820] active:scale-95 transform transition-all duration-150 shadow-lg
               disabled:opacity-50 disabled:cursor-not-allowed">
        Check out
    </button>
</div>

@endsection
