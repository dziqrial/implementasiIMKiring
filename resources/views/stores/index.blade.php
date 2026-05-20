@extends('layouts.app')

@section('title', 'Stores')

@section('content')

{{-- Header --}}
<div class="sticky top-0 z-20 bg-[#3B2F2F] text-white flex items-center justify-center px-4 h-14 shadow-md">
    <a href="/" class="absolute left-4 text-white hover:text-[#C49A2A] transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h1 class="text-base font-semibold tracking-wide">Store</h1>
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

{{-- Store List --}}
<div class="mx-4 mt-3 mb-6 bg-white rounded-2xl overflow-hidden shadow-sm divide-y divide-[#F0E8DC]" id="store-list">

    @forelse($stores as $store)
        @php
            $now = \Carbon\Carbon::now();
            $openTime  = \Carbon\Carbon::createFromTimeString($store->open_time);
            $closeTime = \Carbon\Carbon::createFromTimeString($store->close_time);
            $isOpen    = $now->between($openTime, $closeTime) && $store->is_active;
        @endphp

        <a href="/stores/{{ $store->id }}"
           class="flex items-start gap-3 py-3.5 px-4 hover:bg-[#F5F0E8] transition-colors group store-item"
           data-name="{{ strtolower($store->name) }}"
           data-city="{{ strtolower($store->city) }}">

            {{-- Store Icon --}}
            <div class="w-10 h-10 rounded-xl bg-[#3B2F2F] flex items-center justify-center flex-shrink-0 mt-0.5">
                <svg class="w-5 h-5 text-[#C49A2A]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>

            {{-- Store Info --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-sm font-semibold text-[#1A1A1A] leading-tight group-hover:text-[#C49A2A] transition-colors">
                        {{ $store->name }}
                    </p>
                    {{-- Open/Closed Badge --}}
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

            {{-- Arrow --}}
            <svg class="w-4 h-4 text-[#B0A090] flex-shrink-0 mt-1 group-hover:text-[#C49A2A] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </a>

    @empty
        <div class="py-12 flex flex-col items-center gap-3 text-center px-6">
            <div class="w-14 h-14 rounded-2xl bg-[#F5F0E8] flex items-center justify-center">
                <svg class="w-7 h-7 text-[#C49A2A]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <p class="text-sm font-semibold text-[#3B2F2F]">No stores found</p>
            <p class="text-xs text-[#7A6A5A]">Check back soon for store locations near you.</p>
        </div>
    @endforelse

</div>

@endsection

@push('scripts')
<script>
    // --- Leaflet Map ---
    const map = L.map('map').setView([13.8, 100.46], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    const stores = @json($stores);
    stores.forEach(store => {
        const marker = L.marker([store.latitude, store.longitude]).addTo(map);
        marker.bindPopup(
            `<div style="font-family:Inter,sans-serif;min-width:120px;">
                <strong style="color:#3B2F2F;font-size:13px;">${store.name}</strong><br>
                <span style="color:#7A6A5A;font-size:11px;">${store.address}</span>
            </div>`
        );
    });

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
