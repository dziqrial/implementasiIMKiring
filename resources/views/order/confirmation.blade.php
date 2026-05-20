@extends('layouts.app')

@section('title', 'Order Confirmed')

@section('content')

<div class="flex flex-col items-center justify-center min-h-screen px-8 text-center bg-white">

    {{-- Decorative background circle --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-[#F5F0E8] rounded-full opacity-60"></div>
        <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-[#F5F0E8] rounded-full opacity-40"></div>
    </div>

    {{-- Green checkmark circle --}}
    <div class="relative z-10 w-28 h-28 bg-[#4CAF77]/10 rounded-full flex items-center justify-center shadow-[0_0_0_12px_rgba(76,175,119,0.07)]">
        <div class="w-20 h-20 bg-[#4CAF77] rounded-full flex items-center justify-center shadow-lg">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
    </div>

    {{-- Text content --}}
    <h1 class="relative z-10 text-xl font-bold text-[#1A1A1A] mt-6 leading-snug">
        Your order has been received
    </h1>

    <p class="relative z-10 text-sm text-[#7A6A5A] mt-2">
        Order <span class="font-semibold text-[#3B2F2F]">{{ $order->order_number }}</span>
    </p>

    @if($order->store)
        <p class="relative z-10 text-xs text-[#7A6A5A] mt-1">
            {{ $order->store->name }}
        </p>
    @endif

    @if($order->pickup_time)
        <div class="relative z-10 mt-4 flex items-center gap-2 bg-[#F5F0E8] rounded-full px-4 py-2">
            <svg class="w-4 h-4 text-[#C49A2A]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="text-xs font-medium text-[#3B2F2F]">
                Pick up at {{ \Carbon\Carbon::parse($order->pickup_time)->format('H:i') }}
            </span>
        </div>
    @endif

    {{-- Item summary --}}
    @if($order->items && $order->items->count() > 0)
        <div class="relative z-10 mt-5 w-full bg-[#F5F0E8] rounded-2xl p-4 text-left">
            <p class="text-[10px] font-bold text-[#7A6A5A] uppercase tracking-widest mb-2">Order summary</p>
            <div class="space-y-1.5">
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between">
                        <p class="text-xs text-[#3B2F2F] font-medium">
                            {{ $item->quantity }}× {{ $item->product_name }}
                        </p>
                        <p class="text-xs font-semibold text-[#C49A2A]">
                            ฿{{ number_format($item->total_price, 0) }}
                        </p>
                    </div>
                @endforeach
            </div>
            <div class="mt-2.5 pt-2.5 border-t border-[#E0D8CC] flex items-center justify-between">
                <p class="text-xs font-bold text-[#1A1A1A]">Total</p>
                <p class="text-sm font-bold text-[#C49A2A]">฿{{ number_format($order->total, 0) }}</p>
            </div>
        </div>
    @endif

    {{-- CTA button --}}
    <a href="/order/{{ $order->id }}/status"
       class="relative z-10 mt-6 inline-flex items-center gap-2 bg-[#C49A2A] text-white font-bold text-sm px-8 py-3.5 rounded-full shadow-lg active:scale-95 transition-transform">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        Check status
    </a>

    {{-- Back to menu link --}}
    <a href="/menu"
       class="relative z-10 mt-4 text-xs text-[#7A6A5A] underline underline-offset-2 active:scale-95 transition-transform">
        Back to menu
    </a>

</div>

@endsection
