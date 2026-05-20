@extends('layouts.app')

@section('title', 'Order Status')

@section('content')

{{-- Header --}}
<div class="sticky top-0 z-20 bg-[#3B2F2F] text-white flex items-center justify-center px-4 h-14 shadow-md">
    <a href="/" class="absolute left-4 text-white hover:text-[#C49A2A] transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h1 class="text-base font-semibold tracking-wide">Status</h1>
</div>

{{-- Map --}}
<div id="map" class="w-full" style="height: 200px; z-index: 1;"></div>

{{-- ========================
     ORDER INFO CARD
     ======================== --}}
<div class="mx-4 mt-3 bg-white rounded-2xl p-4 shadow-sm">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-[#F5F0E8] rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-[#C49A2A]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-[#1A1A1A] truncate">{{ $order->store->name }}</p>
            <p class="text-xs text-[#7A6A5A] truncate">{{ $order->store->address }}</p>
        </div>
        @if($order->pickup_time)
            <div class="flex-shrink-0 text-right">
                <p class="text-[10px] text-[#7A6A5A]">Pick up at</p>
                <p class="text-sm font-bold text-[#C49A2A]">
                    {{ \Carbon\Carbon::parse($order->pickup_time)->format('H:i') }}
                </p>
            </div>
        @endif
    </div>
</div>

{{-- ========================
     STATUS STEPPER
     ======================== --}}
@php
    $steps = [
        ['key' => 'received', 'label' => 'Received',  'icon' => 'received'],
        ['key' => 'making',   'label' => 'Making',    'icon' => 'making'],
        ['key' => 'ready',    'label' => 'Ready',     'icon' => 'ready'],
    ];

    $statusOrder = ['received' => 0, 'making' => 1, 'ready' => 2, 'completed' => 3, 'cancelled' => -1];
    $currentIdx  = $statusOrder[$order->status] ?? 0;
@endphp

<div class="mx-4 mt-4 bg-white rounded-2xl p-4 shadow-sm" id="status-stepper">
    <div class="flex items-center justify-between relative">

        {{-- Connecting lines (behind circles) --}}
        <div class="absolute left-0 right-0 top-5 flex items-center px-7">
            <div class="flex-1 h-0.5 {{ $currentIdx >= 1 ? 'bg-[#C49A2A]' : 'bg-gray-200' }} transition-colors duration-500"></div>
            <div class="flex-1 h-0.5 {{ $currentIdx >= 2 ? 'bg-[#C49A2A]' : 'bg-gray-200' }} transition-colors duration-500 ml-0"></div>
        </div>

        @foreach($steps as $i => $step)
            @php
                $isDone   = $currentIdx > $i;
                $isActive = $currentIdx === $i;
                $isPending = $currentIdx < $i;
            @endphp
            <div class="flex flex-col items-center gap-2 z-10 flex-1">
                {{-- Circle --}}
                <div class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-500
                    {{ $isDone   ? 'bg-[#C49A2A] shadow-md' : '' }}
                    {{ $isActive ? 'bg-[#C49A2A] shadow-[0_0_0_4px_rgba(196,154,42,0.25)]' : '' }}
                    {{ $isPending ? 'bg-gray-100 border-2 border-gray-200' : '' }}">

                    @if($isDone)
                        {{-- Checkmark --}}
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    @elseif($isActive)
                        {{-- Step number or icon --}}
                        @if($step['icon'] === 'received')
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @elseif($step['icon'] === 'making')
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @else
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        @endif
                    @else
                        <span class="text-xs font-bold text-gray-400">{{ $i + 1 }}</span>
                    @endif
                </div>

                {{-- Label --}}
                <p class="text-[10px] font-semibold text-center leading-tight
                    {{ $isDone || $isActive ? 'text-[#C49A2A]' : 'text-gray-400' }}">
                    {{ $step['label'] }}
                </p>
            </div>
        @endforeach
    </div>

    {{-- Status text --}}
    <div class="mt-4 pt-3 border-t border-[#F0E8DC] text-center">
        <p class="text-[10px] text-[#7A6A5A] uppercase tracking-widest">Current status</p>
        <p id="status-text"
           class="text-sm font-bold mt-1
            {{ $order->status === 'cancelled' ? 'text-red-500' : 'text-[#C49A2A]' }}">
            @switch($order->status)
                @case('received')   Order Received @break
                @case('making')     Being Prepared @break
                @case('ready')      Ready for Pick-up @break
                @case('completed')  Completed @break
                @case('cancelled')  Cancelled @break
                @default            {{ ucfirst($order->status) }}
            @endswitch
        </p>
    </div>
</div>

{{-- ========================
     ORDER DETAIL CARD
     ======================== --}}
<div class="mx-4 mt-4 bg-white rounded-2xl p-4 shadow-sm">
    <div class="flex items-center justify-between mb-3">
        <p class="text-sm font-bold text-[#1A1A1A]">{{ $order->order_number }}</p>
        <span class="text-xs text-[#7A6A5A]">
            {{ \Carbon\Carbon::parse($order->created_at)->format('d M, H:i') }}
        </span>
    </div>

    <div class="space-y-3">
        @foreach($order->items as $item)
            <div class="flex items-start gap-3">
                {{-- Image --}}
                <div class="w-12 h-12 bg-[#F5F0E8] rounded-xl overflow-hidden flex items-center justify-center flex-shrink-0">
                    @if($item->product_image)
                        <img src="{{ asset('storage/' . $item->product_image) }}"
                             alt="{{ $item->product_name }}"
                             class="w-full h-full object-cover">
                    @else
                        <svg class="w-6 h-6 text-[#C49A2A] opacity-50" viewBox="0 0 64 64" fill="none">
                            <path d="M12 20h32l-4 28H16L12 20z" fill="#C49A2A" fill-opacity="0.15" stroke="#C49A2A" stroke-width="2" stroke-linejoin="round"/>
                            <path d="M44 24h4a6 6 0 010 12h-4" stroke="#C49A2A" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    @endif
                </div>

                {{-- Details --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-xs font-semibold text-[#1A1A1A]">
                            {{ $item->quantity }}× {{ $item->product_name }}
                        </p>
                        <p class="text-xs font-bold text-[#C49A2A] flex-shrink-0">
                            ฿{{ number_format($item->total_price, 0) }}
                        </p>
                    </div>
                    @if($item->customizations && $item->customizations->count() > 0)
                        <div class="mt-1 space-y-0.5">
                            @foreach($item->customizations as $custom)
                                <p class="text-[10px] text-[#7A6A5A]">
                                    {{ ucfirst($custom->type) }}: {{ $custom->label }}
                                </p>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    {{-- Total --}}
    <div class="mt-4 pt-3 border-t border-[#F0E8DC] flex items-center justify-between">
        <p class="text-sm font-bold text-[#1A1A1A]">Total</p>
        <p class="text-sm font-bold text-[#C49A2A]">฿{{ number_format($order->total, 0) }}</p>
    </div>
</div>

{{-- Spacer --}}
<div class="h-6"></div>

@endsection

@push('scripts')
<script>
    // --- Leaflet Map ---
    const storeLat = {{ $order->store->latitude }};
    const storeLng = {{ $order->store->longitude }};

    const map = L.map('map').setView([storeLat, storeLng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    // Store marker
    const storeMarker = L.marker([storeLat, storeLng]).addTo(map);
    storeMarker.bindPopup(
        `<div style="font-family:Inter,sans-serif;min-width:120px;">
            <strong style="color:#3B2F2F;font-size:13px;">{{ addslashes($order->store->name) }}</strong><br>
            <span style="color:#7A6A5A;font-size:11px;">{{ addslashes($order->store->address) }}</span>
        </div>`
    ).openPopup();

    // --- Auto-refresh status every 10 seconds ---
    const statusStepMap = {
        'received':  0,
        'making':    1,
        'ready':     2,
        'completed': 3,
        'cancelled': -1,
    };

    const statusLabels = {
        'received':  'Order Received',
        'making':    'Being Prepared',
        'ready':     'Ready for Pick-up',
        'completed': 'Completed',
        'cancelled': 'Cancelled',
    };

    function updateStepper(status) {
        const idx = statusStepMap[status] ?? 0;
        const circles = document.querySelectorAll('#status-stepper .flex-1.flex.flex-col .w-10');
        const labels  = document.querySelectorAll('#status-stepper .flex-1.flex.flex-col p');
        const lines   = document.querySelectorAll('#status-stepper .h-0\\.5');

        // Update lines
        if (lines[0]) lines[0].className = lines[0].className.replace(/bg-\[#C49A2A\]|bg-gray-200/g, idx >= 1 ? 'bg-[#C49A2A]' : 'bg-gray-200');
        if (lines[1]) lines[1].className = lines[1].className.replace(/bg-\[#C49A2A\]|bg-gray-200/g, idx >= 2 ? 'bg-[#C49A2A]' : 'bg-gray-200');

        // Update status text
        const statusEl = document.getElementById('status-text');
        if (statusEl) {
            statusEl.textContent = statusLabels[status] || status;
            statusEl.className = statusEl.className.replace(/text-red-500|text-\[#C49A2A\]/g,
                status === 'cancelled' ? 'text-red-500' : 'text-[#C49A2A]');
        }
    }

    setInterval(() => {
        fetch('/api/orders/{{ $order->id }}/status', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            }
        })
        .then(r => r.ok ? r.json() : null)
        .then(data => {
            if (!data || !data.status) return;
            document.getElementById('status-text').textContent = statusLabels[data.status] || data.status;
            updateStepper(data.status);

            // Redirect to confirmation if completed
            if (data.status === 'completed') {
                clearInterval(pollInterval);
            }
        })
        .catch(() => { /* silent fail */ });
    }, 10000);
</script>
@endpush
