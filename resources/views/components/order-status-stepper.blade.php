@props(['order'])

@php
    $steps = [
        ['key' => 'received', 'label' => 'Received',  'desc' => 'Order placed'],
        ['key' => 'making',   'label' => 'Making',    'desc' => 'Being prepared'],
        ['key' => 'ready',    'label' => 'Ready',     'desc' => 'Ready for pick-up'],
    ];

    $statusOrder = ['received' => 0, 'making' => 1, 'ready' => 2, 'completed' => 3, 'cancelled' => -1];
    $currentIdx  = $statusOrder[$order->status] ?? 0;

    // Icons path data
    $checkIcon  = 'M5 13l4 4L19 7';
    $clockIcon  = 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z';
    $bagIcon    = 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z';
@endphp

<div class="bg-white rounded-2xl p-5 shadow-sm">

    <h3 class="text-sm font-bold text-[#1A1A1A] mb-4">Order Status</h3>

    <div class="relative flex items-start gap-0">

        @foreach($steps as $idx => $step)
            @php
                $stepIdx   = $statusOrder[$step['key']];
                $isDone    = $currentIdx > $stepIdx;
                $isActive  = $currentIdx === $stepIdx;
                $isPending = $currentIdx < $stepIdx;

                $circleClass = match(true) {
                    $isDone   => 'bg-[#4CAF77] border-[#4CAF77] text-white',
                    $isActive => 'bg-[#C49A2A] border-[#C49A2A] text-white animate-pulse',
                    default   => 'bg-white border-gray-200 text-gray-300',
                };

                $labelClass = match(true) {
                    $isDone || $isActive => 'text-[#1A1A1A] font-semibold',
                    default              => 'text-gray-400 font-medium',
                };

                $descClass = match(true) {
                    $isDone || $isActive => 'text-[#7A6A5A]',
                    default              => 'text-gray-300',
                };
            @endphp

            <div class="flex-1 flex flex-col items-center relative">

                {{-- Connector line (before current step) --}}
                @if($idx > 0)
                    @php $prevDone = $currentIdx > $statusOrder[$steps[$idx-1]['key']]; @endphp
                    <div class="absolute top-4 right-1/2 w-full h-0.5 -z-0
                                {{ $prevDone ? 'bg-[#4CAF77]' : 'bg-gray-200' }}">
                    </div>
                @endif

                {{-- Step circle --}}
                <div class="relative z-10 w-8 h-8 rounded-full border-2 flex items-center justify-center
                            {{ $circleClass }} transition-all duration-300">

                    @if($isDone)
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $checkIcon }}"/>
                        </svg>
                    @elseif($isActive)
                        @if($step['key'] === 'received')
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $clockIcon }}"/>
                            </svg>
                        @elseif($step['key'] === 'ready')
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $bagIcon }}"/>
                            </svg>
                        @else
                            {{-- Making: flame/chef --}}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/>
                            </svg>
                        @endif
                    @else
                        <span class="w-2 h-2 rounded-full bg-current opacity-40"></span>
                    @endif
                </div>

                {{-- Label --}}
                <div class="mt-2 text-center px-1">
                    <p class="text-[11px] {{ $labelClass }}">{{ $step['label'] }}</p>
                    <p class="text-[10px] {{ $descClass }} mt-0.5 hidden sm:block">{{ $step['desc'] }}</p>
                </div>
            </div>
        @endforeach

    </div>

    {{-- Cancelled state --}}
    @if($order->status === 'cancelled')
        <div class="mt-4 flex items-center gap-2 bg-red-50 border border-red-100 rounded-xl px-4 py-2">
            <svg class="w-4 h-4 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            <p class="text-xs text-red-600 font-medium">This order has been cancelled.</p>
        </div>
    @elseif($order->status === 'completed')
        <div class="mt-4 flex items-center gap-2 bg-[#f0faf5] border border-[#4CAF77]/30 rounded-xl px-4 py-2">
            <svg class="w-4 h-4 text-[#4CAF77] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            <p class="text-xs text-[#4CAF77] font-medium">Order completed. Enjoy your coffee!</p>
        </div>
    @endif
</div>
