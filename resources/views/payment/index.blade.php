@extends('layouts.app')

@section('title', 'Payment')

@section('content')

{{-- Header --}}
<div class="sticky top-0 z-20 bg-[#3B2F2F] text-white flex items-center justify-center px-4 h-14 shadow-md">
    <h1 class="text-base font-semibold tracking-wide">Payment</h1>
</div>

{{-- Flash messages --}}
@if(session('success'))
    <div class="mx-4 mt-3 bg-[#4CAF77]/15 border border-[#4CAF77]/30 rounded-xl px-4 py-3 flex items-center gap-2">
        <svg class="w-4 h-4 text-[#4CAF77] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <p class="text-[#3B2F2F] text-sm font-medium">{{ session('success') }}</p>
    </div>
@endif

@if(session('error'))
    <div class="mx-4 mt-3 bg-red-50 border border-red-200 rounded-xl px-4 py-3 flex items-center gap-2">
        <svg class="w-4 h-4 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856C18.448 19 19 18.448 19 17.5V6.5C19 5.552 18.448 5 17.5 5H6.5C5.552 5 5 5.552 5 6.5v11c0 .948.552 1.5 1.562 1.5z"/>
        </svg>
        <p class="text-red-600 text-sm font-medium">{{ session('error') }}</p>
    </div>
@endif

{{-- Payment methods list --}}
@if(isset($paymentMethods) && $paymentMethods->count() > 0)

    @foreach($paymentMethods as $method)
        @php
            $isCard = in_array($method->type, ['visa', 'mastercard']);
            $bgGradient = match($method->type) {
                'visa'        => 'from-[#3B2F2F] to-[#5C4A32]',
                'mastercard'  => 'from-[#3B2F2F] to-[#4A3050]',
                'promptpay'   => 'from-[#1A6B4A] to-[#2D8A62]',
                'truemoney'   => 'from-[#B5390A] to-[#E05020]',
                default       => 'from-[#3B2F2F] to-[#5C4A32]',
            };
        @endphp

        <div class="mx-4 mt-4 relative">
            {{-- Card visual --}}
            <div class="bg-gradient-to-br {{ $bgGradient }} rounded-2xl p-5 text-white overflow-hidden relative shadow-xl">

                {{-- Decorative circles --}}
                <div class="absolute -top-8 -right-8 w-32 h-32 bg-white/5 rounded-full"></div>
                <div class="absolute -bottom-6 -right-4 w-24 h-24 bg-white/5 rounded-full"></div>
                <div class="absolute top-4 -left-8 w-20 h-20 bg-white/5 rounded-full"></div>

                {{-- Top row: type logo + default badge --}}
                <div class="flex items-center justify-between mb-5 relative z-10">
                    <div class="flex items-center gap-2">
                        @if($method->type === 'visa')
                            <span class="text-lg font-black tracking-tighter italic">VISA</span>
                        @elseif($method->type === 'mastercard')
                            <div class="flex items-center">
                                <div class="w-7 h-7 bg-red-500 rounded-full opacity-90 -mr-2"></div>
                                <div class="w-7 h-7 bg-yellow-400 rounded-full opacity-90"></div>
                                <span class="ml-2 text-xs font-bold tracking-wide">MC</span>
                            </div>
                        @elseif($method->type === 'promptpay')
                            <span class="text-sm font-bold tracking-wide bg-white/20 px-2.5 py-1 rounded-full">PromptPay</span>
                        @elseif($method->type === 'truemoney')
                            <span class="text-sm font-bold tracking-wide bg-white/20 px-2.5 py-1 rounded-full">TrueMoney</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        @if($method->is_default)
                            <span class="text-[10px] font-bold bg-[#C49A2A] text-white px-2 py-0.5 rounded-full">Default</span>
                        @endif
                        {{-- Edit hint --}}
                        <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                </div>

                {{-- Card number or wallet ID --}}
                @if($isCard && $method->card_number_last4)
                    <div class="relative z-10 mb-4">
                        <p class="text-base font-mono tracking-[0.2em] font-medium">
                            •••• &nbsp;•••• &nbsp;•••• &nbsp;{{ $method->card_number_last4 }}
                        </p>
                    </div>
                @else
                    <div class="relative z-10 mb-4">
                        <p class="text-sm font-medium opacity-70">Wallet Account</p>
                    </div>
                @endif

                {{-- Bottom row: name + expiry --}}
                <div class="flex items-end justify-between relative z-10">
                    <div>
                        <p class="text-[9px] text-white/50 uppercase tracking-widest mb-0.5">Card holder</p>
                        <p class="text-sm font-semibold">
                            {{ $method->card_holder ?? auth()->user()->name }}
                        </p>
                    </div>
                    @if($method->card_expiry)
                        <div class="text-right">
                            <p class="text-[9px] text-white/50 uppercase tracking-widest mb-0.5">Expires</p>
                            <p class="text-sm font-semibold">{{ $method->card_expiry }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Action buttons below card --}}
            <div class="flex items-center justify-between mt-2 px-1">
                @if(!$method->is_default)
                    <form action="/payment/{{ $method->id }}/default" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            class="text-xs text-[#7A6A5A] font-medium hover:text-[#C49A2A] active:scale-95 transition-all">
                            Set as default
                        </button>
                    </form>
                @else
                    <span class="text-xs text-[#7A6A5A]">&nbsp;</span>
                @endif

                <form action="/payment/{{ $method->id }}/delete" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        onclick="return confirm('Remove this payment method?')"
                        class="text-xs font-semibold text-red-400 hover:text-red-600 active:scale-95 transition-all flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Remove
                    </button>
                </form>
            </div>
        </div>
    @endforeach

@else
    {{-- Empty state --}}
    <div class="mx-4 mt-8 flex flex-col items-center text-center">
        <div class="w-20 h-20 bg-[#F5F0E8] rounded-2xl flex items-center justify-center mb-4 shadow-inner">
            <svg class="w-10 h-10 text-[#C49A2A] opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
        </div>
        <p class="text-base font-semibold text-[#3B2F2F]">No payment methods</p>
        <p class="text-sm text-[#7A6A5A] mt-1">Add a card or wallet to pay for your orders.</p>
    </div>
@endif

{{-- Add New Card button --}}
<div class="mx-4 mt-5 mb-6">
    <a href="/payment/add"
       class="flex items-center justify-center gap-2 w-full bg-[#C49A2A] text-white font-bold text-sm py-4 rounded-full shadow-lg active:scale-95 transition-transform hover:bg-[#b08820]">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Add New Card
    </a>
</div>

@endsection
