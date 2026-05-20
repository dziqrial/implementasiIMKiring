@php
    $unreadCount = auth()->check()
        ? \App\Models\InboxMessage::where('user_id', auth()->id())->where('is_read', false)->count()
        : 0;

    $navItems = [
        [
            'href'  => '/',
            'label' => 'Home',
            'match' => [''],
            'icon'  => 'home',
        ],
        [
            'href'  => '/payment',
            'label' => 'Payment',
            'match' => ['payment', 'payment/*'],
            'icon'  => 'payment',
        ],
        [
            'href'  => '/order/basket',
            'label' => 'Order',
            'match' => ['order', 'order/*'],
            'icon'  => 'order',
        ],
        [
            'href'  => '/inbox',
            'label' => 'Inbox',
            'match' => ['inbox', 'inbox/*'],
            'icon'  => 'inbox',
            'badge' => $unreadCount,
        ],
    ];
@endphp

<nav class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-[390px] h-16 bg-[#3B2F2F] z-50 flex items-center justify-around px-2 shadow-[0_-4px_16px_rgba(0,0,0,0.18)]">

    @foreach($navItems as $item)
        @php
            $isActive = false;
            foreach ($item['match'] as $pattern) {
                if ($pattern === '' && request()->is('/')) {
                    $isActive = true;
                    break;
                }
                if ($pattern !== '' && request()->is($pattern)) {
                    $isActive = true;
                    break;
                }
            }
            $activeColor  = 'text-[#C49A2A]';
            $defaultColor = 'text-gray-400';
            $color = $isActive ? $activeColor : $defaultColor;
        @endphp

        <a href="{{ $item['href'] }}"
           class="flex flex-col items-center justify-center gap-1 flex-1 py-1 group relative {{ $color }} transition-colors duration-150 hover:text-[#C49A2A]">

            {{-- Icon --}}
            <div class="relative">

                @if($item['icon'] === 'home')
                    <svg class="w-6 h-6" fill="{{ $isActive ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>

                @elseif($item['icon'] === 'payment')
                    <svg class="w-6 h-6" fill="{{ $isActive ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>

                @elseif($item['icon'] === 'order')
                    <svg class="w-6 h-6" fill="{{ $isActive ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>

                @elseif($item['icon'] === 'inbox')
                    <svg class="w-6 h-6" fill="{{ $isActive ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    {{-- Unread badge --}}
                    @if(!empty($item['badge']) && $item['badge'] > 0)
                        <span class="absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center px-1 leading-none">
                            {{ $item['badge'] > 99 ? '99+' : $item['badge'] }}
                        </span>
                    @endif
                @endif

            </div>

            {{-- Label --}}
            <span class="text-[10px] font-medium leading-none">{{ $item['label'] }}</span>

            {{-- Active indicator dot --}}
            @if($isActive)
                <span class="absolute top-0 left-1/2 -translate-x-1/2 w-1 h-1 rounded-full bg-[#C49A2A]"></span>
            @endif
        </a>
    @endforeach

</nav>
