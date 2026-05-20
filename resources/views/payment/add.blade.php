@extends('layouts.app')

@section('title', 'Add Payment')

@section('content')

{{-- Header --}}
<div class="sticky top-0 z-20 bg-[#3B2F2F] text-white flex items-center justify-center px-4 h-14 shadow-md">
    <a href="/payment" class="absolute left-4 text-white hover:text-[#C49A2A] transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h1 class="text-base font-semibold tracking-wide">Add Payment</h1>
</div>

{{-- Validation errors --}}
@if($errors->any())
    <div class="mx-4 mt-3 bg-red-50 border border-red-200 rounded-2xl px-4 py-3 space-y-1">
        @foreach($errors->all() as $error)
            <p class="text-xs text-red-600 leading-relaxed">{{ $error }}</p>
        @endforeach
    </div>
@endif

<div
    x-data="{
        type: '{{ old('type', 'visa') }}',
        cardNumber: '{{ old('card_number_last4') }}',
        cardHolder: '{{ old('card_holder', auth()->user()->name) }}',
        cardExpiry: '{{ old('card_expiry') }}',
        isCardType() { return ['visa', 'mastercard'].includes(this.type); }
    }"
    class="px-4 pt-5 pb-32">

    {{-- Card Preview --}}
    <div class="relative mb-6">
        <div class="rounded-2xl p-5 text-white overflow-hidden shadow-xl transition-all duration-500"
             :class="{
                 'bg-gradient-to-br from-[#3B2F2F] to-[#5C4A32]': type === 'visa',
                 'bg-gradient-to-br from-[#3B2F2F] to-[#4A3050]': type === 'mastercard',
                 'bg-gradient-to-br from-[#1A6B4A] to-[#2D8A62]': type === 'promptpay',
                 'bg-gradient-to-br from-[#B5390A] to-[#E05020]': type === 'truemoney',
             }">

            {{-- Decorative circles --}}
            <div class="absolute -top-8 -right-8 w-32 h-32 bg-white/5 rounded-full"></div>
            <div class="absolute -bottom-6 -right-4 w-24 h-24 bg-white/5 rounded-full"></div>

            {{-- Type logo --}}
            <div class="relative z-10 mb-5">
                <template x-if="type === 'visa'">
                    <span class="text-xl font-black tracking-tighter italic">VISA</span>
                </template>
                <template x-if="type === 'mastercard'">
                    <div class="flex items-center gap-2">
                        <div class="flex items-center">
                            <div class="w-7 h-7 bg-red-500 rounded-full opacity-90 -mr-2"></div>
                            <div class="w-7 h-7 bg-yellow-400 rounded-full opacity-90"></div>
                        </div>
                        <span class="text-sm font-bold">Mastercard</span>
                    </div>
                </template>
                <template x-if="type === 'promptpay'">
                    <span class="text-sm font-bold tracking-wide bg-white/20 px-3 py-1 rounded-full">PromptPay</span>
                </template>
                <template x-if="type === 'truemoney'">
                    <span class="text-sm font-bold tracking-wide bg-white/20 px-3 py-1 rounded-full">TrueMoney</span>
                </template>
            </div>

            {{-- Card number --}}
            <div class="relative z-10 mb-4">
                <template x-if="isCardType()">
                    <p class="text-base font-mono tracking-[0.2em] font-medium">
                        •••• &nbsp;•••• &nbsp;•••• &nbsp;<span x-text="cardNumber || '0000'"></span>
                    </p>
                </template>
                <template x-if="!isCardType()">
                    <p class="text-sm font-medium opacity-70">Wallet Account</p>
                </template>
            </div>

            {{-- Bottom row --}}
            <div class="relative z-10 flex items-end justify-between">
                <div>
                    <p class="text-[9px] text-white/50 uppercase tracking-widest mb-0.5">Card holder</p>
                    <p class="text-sm font-semibold" x-text="cardHolder || 'Your Name'"></p>
                </div>
                <template x-if="isCardType()">
                    <div class="text-right">
                        <p class="text-[9px] text-white/50 uppercase tracking-widest mb-0.5">Expires</p>
                        <p class="text-sm font-semibold" x-text="cardExpiry || 'MM/YY'"></p>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- Form --}}
    <form action="/payment/add" method="POST" id="add-payment-form">
        @csrf

        {{-- Type selector --}}
        <div class="mb-5">
            <label class="block text-[10px] font-bold text-[#7A6A5A] uppercase tracking-widest mb-2">
                Payment type
            </label>
            <div class="grid grid-cols-2 gap-2">
                @foreach([
                    ['value' => 'visa',       'label' => 'Visa'],
                    ['value' => 'mastercard',  'label' => 'Mastercard'],
                    ['value' => 'promptpay',   'label' => 'PromptPay'],
                    ['value' => 'truemoney',   'label' => 'TrueMoney'],
                ] as $option)
                    <button
                        type="button"
                        @click="type = '{{ $option['value'] }}'"
                        :class="type === '{{ $option['value'] }}'
                            ? 'bg-[#C49A2A] text-white border-[#C49A2A] shadow-md'
                            : 'bg-white text-[#7A6A5A] border-gray-200'"
                        class="border text-sm font-semibold py-3 rounded-2xl transition-all duration-200 active:scale-95">
                        {{ $option['label'] }}
                    </button>
                @endforeach
            </div>
            <input type="hidden" name="type" :value="type">
        </div>

        {{-- Card fields (only for visa/mastercard) --}}
        <div x-show="isCardType()" x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="space-y-4">

            {{-- Last 4 digits --}}
            <div>
                <label class="block text-[10px] font-bold text-[#7A6A5A] uppercase tracking-widest mb-1.5">
                    Last 4 digits
                </label>
                <input
                    type="text"
                    name="card_number_last4"
                    x-model="cardNumber"
                    maxlength="4"
                    pattern="[0-9]{4}"
                    inputmode="numeric"
                    placeholder="e.g. 4242"
                    :required="isCardType()"
                    value="{{ old('card_number_last4') }}"
                    class="w-full h-12 px-4 bg-white border border-[#D6C9B8] rounded-2xl text-sm text-[#1A1A1A] placeholder-[#B0A090]
                           focus:outline-none focus:ring-2 focus:ring-[#C49A2A] focus:border-transparent transition-all"
                >
            </div>

            {{-- Expiry --}}
            <div>
                <label class="block text-[10px] font-bold text-[#7A6A5A] uppercase tracking-widest mb-1.5">
                    Expiry (MM/YY)
                </label>
                <input
                    type="text"
                    name="card_expiry"
                    x-model="cardExpiry"
                    maxlength="5"
                    placeholder="MM/YY"
                    :required="isCardType()"
                    value="{{ old('card_expiry') }}"
                    class="w-full h-12 px-4 bg-white border border-[#D6C9B8] rounded-2xl text-sm text-[#1A1A1A] placeholder-[#B0A090]
                           focus:outline-none focus:ring-2 focus:ring-[#C49A2A] focus:border-transparent transition-all"
                    @input="
                        let v = $event.target.value.replace(/\D/g,'');
                        if (v.length > 2) v = v.slice(0,2) + '/' + v.slice(2,4);
                        $event.target.value = v;
                        cardExpiry = $event.target.value;
                    "
                >
            </div>
        </div>

        {{-- Card holder name --}}
        <div class="mt-4">
            <label class="block text-[10px] font-bold text-[#7A6A5A] uppercase tracking-widest mb-1.5">
                Card holder name
            </label>
            <input
                type="text"
                name="card_holder"
                x-model="cardHolder"
                placeholder="Name on card"
                value="{{ old('card_holder', auth()->user()->name) }}"
                class="w-full h-12 px-4 bg-white border border-[#D6C9B8] rounded-2xl text-sm text-[#1A1A1A] placeholder-[#B0A090]
                       focus:outline-none focus:ring-2 focus:ring-[#C49A2A] focus:border-transparent transition-all"
            >
        </div>

        {{-- Set as default --}}
        <div class="mt-4 flex items-center gap-3 bg-white rounded-2xl p-4">
            <input type="checkbox" name="is_default" id="is_default" value="1"
                   {{ old('is_default') ? 'checked' : '' }}
                   class="w-4 h-4 accent-[#C49A2A] rounded cursor-pointer">
            <label for="is_default" class="text-sm text-[#3B2F2F] font-medium cursor-pointer">
                Set as default payment method
            </label>
        </div>

    </form>

</div>

{{-- Fixed submit button --}}
<div class="fixed bottom-16 left-1/2 -translate-x-1/2 w-full max-w-[390px] px-4 pb-3 pt-3 bg-gradient-to-t from-[#F5F0E8] via-[#F5F0E8]/90 to-transparent z-30">
    <button
        type="submit"
        form="add-payment-form"
        class="w-full py-4 bg-[#C49A2A] text-white font-bold text-base rounded-full
               hover:bg-[#b08820] active:scale-95 transform transition-all duration-150 shadow-lg">
        Add Card
    </button>
</div>

@endsection
