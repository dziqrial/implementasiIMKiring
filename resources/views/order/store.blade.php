@extends('layouts.app')

@section('title', 'Pick-up Store')

@section('content')

{{-- Header --}}
<div class="sticky top-0 z-20 bg-[#3B2F2F] text-white flex items-center justify-center px-4 h-14 shadow-md">
    <a href="/menu" class="absolute left-4 text-white hover:text-[#C49A2A] transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h1 class="text-base font-semibold tracking-wide">Pick-up Store</h1>
</div>

{{-- Map --}}
<div id="map" class="w-full" style="height: 250px; z-index: 1;"></div>

{{-- Search Bar --}}
<div class="mx-4 mt-3">
    <div class="relative">
        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-[#7A6A5A]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
        </svg>
        <input
            type="text"
            id="store-search"
            placeholder="Select Store"
            class="w-full h-11 pl-10 pr-4 rounded-full bg-white border border-[#D6C9B8] text-sm text-[#1A1A1A] placeholder-[#B0A090] focus:outline-none focus:ring-2 focus:ring-[#C49A2A] focus:border-transparent transition-all"
        >
    </div>
</div>

{{-- Validation Errors --}}
@if($errors->any())
    <div class="mx-4 mt-3 bg-red-50 border border-red-200 rounded-2xl px-4 py-3">
        @foreach($errors->all() as $error)
            <p class="text-xs text-red-600">{{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- Store Selection Form --}}
<form action="/order/store" method="POST" id="store-form">
    @csrf
    <input type="hidden" name="store_id" id="selected-store-id" value="{{ old('store_id', session('basket.store_id')) }}">

    {{-- Store List --}}
    <div class="mx-4 mt-3 mb-32 bg-white rounded-2xl overflow-hidden shadow-sm divide-y divide-[#F0E8DC]" id="store-list">

        @forelse($stores as $store)
            @php
                $now = \Carbon\Carbon::now();
                $openTime  = \Carbon\Carbon::createFromTimeString($store->open_time);
                $closeTime = \Carbon\Carbon::createFromTimeString($store->close_time);
                $isOpen    = $now->between($openTime, $closeTime) && $store->is_active;
                $isSelected = (old('store_id', session('basket.store_id')) == $store->id);
            @endphp

            <label
                for="store-{{ $store->id }}"
                class="flex items-start gap-3 py-3.5 px-4 cursor-pointer hover:bg-[#F5F0E8] transition-colors store-item
                       {{ $isSelected ? 'bg-[#FBF6EC]' : '' }}"
                data-name="{{ strtolower($store->name) }}"
                data-city="{{ strtolower($store->city) }}"
                data-lat="{{ $store->latitude }}"
                data-lng="{{ $store->longitude }}"
                data-id="{{ $store->id }}"
                onclick="selectStore({{ $store->id }}, {{ $store->latitude }}, {{ $store->longitude }})"
            >
                {{-- Radio --}}
                <div class="flex items-center justify-center w-5 h-5 mt-0.5 flex-shrink-0">
                    <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-all
                        {{ $isSelected ? 'border-[#C49A2A] bg-[#C49A2A]' : 'border-gray-300' }}"
                        id="radio-visual-{{ $store->id }}">
                        @if($isSelected)
                            <div class="w-2 h-2 rounded-full bg-white"></div>
                        @endif
                    </div>
                </div>
                <input type="radio" name="_store_radio" id="store-{{ $store->id }}" value="{{ $store->id }}"
                    class="sr-only" {{ $isSelected ? 'checked' : '' }}>

                {{-- Store Info --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-sm font-semibold text-[#1A1A1A] leading-tight">{{ $store->name }}</p>
                        <span class="flex-shrink-0 text-[10px] font-bold px-2 py-0.5 rounded-full
                            {{ $isOpen ? 'bg-[#4CAF77]/15 text-[#4CAF77]' : 'bg-red-100 text-red-500' }}">
                            {{ $isOpen ? 'OPEN' : 'CLOSED' }}
                        </span>
                    </div>
                    <p class="text-xs text-[#7A6A5A] mt-0.5 truncate">{{ $store->address }}, {{ $store->city }}</p>
                    <p class="text-xs text-[#7A6A5A] mt-0.5">
                        {{ \Carbon\Carbon::createFromTimeString($store->open_time)->format('H:i') }} –
                        {{ \Carbon\Carbon::createFromTimeString($store->close_time)->format('H:i') }}
                    </p>
                </div>
            </label>

        @empty
            <div class="py-12 flex flex-col items-center gap-3 text-center px-6">
                <p class="text-sm font-semibold text-[#3B2F2F]">No stores available</p>
                <p class="text-xs text-[#7A6A5A]">Please check back later.</p>
            </div>
        @endforelse

    </div>

    {{-- Confirm Button (fixed bottom) --}}
    <div class="fixed bottom-16 left-1/2 -translate-x-1/2 w-full max-w-[390px] px-4 pb-3 pt-3 bg-gradient-to-t from-[#F5F0E8] to-transparent z-30">
        <button
            type="submit"
            class="w-full h-13 py-3.5 bg-[#C49A2A] text-white font-bold text-base rounded-full
                   hover:bg-[#b08820] active:scale-95 transform transition-all duration-150 shadow-lg
                   disabled:opacity-50 disabled:cursor-not-allowed"
            id="confirm-btn"
        >
            Confirm Store
        </button>
    </div>
</form>

@endsection

@push('scripts')
<script>
    // --- Leaflet Map ---
    const map = L.map('map').setView([13.8, 100.46], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    const stores = @json($stores);
    const markers = {};

    stores.forEach(store => {
        const marker = L.marker([store.latitude, store.longitude]).addTo(map);
        marker.bindPopup(
            `<div style="font-family:Inter,sans-serif;min-width:120px;">
                <strong style="color:#3B2F2F;font-size:13px;">${store.name}</strong><br>
                <span style="color:#7A6A5A;font-size:11px;">${store.address}</span>
            </div>`
        );
        markers[store.id] = marker;
    });

    // --- Select store ---
    function selectStore(storeId, lat, lng) {
        // Update hidden input
        document.getElementById('selected-store-id').value = storeId;

        // Update radio visuals
        document.querySelectorAll('[id^="radio-visual-"]').forEach(el => {
            el.classList.remove('border-[#C49A2A]', 'bg-[#C49A2A]');
            el.classList.add('border-gray-300');
            el.innerHTML = '';
        });
        const selected = document.getElementById('radio-visual-' + storeId);
        if (selected) {
            selected.classList.remove('border-gray-300');
            selected.classList.add('border-[#C49A2A]', 'bg-[#C49A2A]');
            selected.innerHTML = '<div class="w-2 h-2 rounded-full bg-white"></div>';
        }

        // Update label backgrounds
        document.querySelectorAll('.store-item').forEach(el => el.classList.remove('bg-[#FBF6EC]'));
        const labelEl = document.querySelector(`[data-id="${storeId}"]`);
        if (labelEl) labelEl.classList.add('bg-[#FBF6EC]');

        // Pan map to store
        map.setView([lat, lng], 14);
        if (markers[storeId]) markers[storeId].openPopup();
    }

    // --- Search filter ---
    const searchInput = document.getElementById('store-search');
    const storeItems  = document.querySelectorAll('.store-item');

    searchInput.addEventListener('input', function () {
        const query = this.value.toLowerCase().trim();
        storeItems.forEach(item => {
            const name = item.getAttribute('data-name') || '';
            const city = item.getAttribute('data-city') || '';
            item.style.display = (name.includes(query) || city.includes(query)) ? '' : 'none';
        });
    });
</script>
@endpush
