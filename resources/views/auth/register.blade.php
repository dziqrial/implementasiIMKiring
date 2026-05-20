@extends('layouts.app')

@section('title', 'Sign Up')

@section('content')
<div class="min-h-screen bg-[#F5F0E8] flex flex-col px-6 py-10">

    {{-- Brand Header --}}
    <div class="flex flex-col items-center mb-8 mt-4">
        <div class="w-16 h-16 bg-[#3B2F2F] rounded-2xl flex items-center justify-center shadow-lg mb-4">
            <svg class="w-9 h-9 text-[#C49A2A]" viewBox="0 0 64 64" fill="currentColor">
                <path d="M10 22h36l-5 30H15L10 22z" fill-opacity="0.2"/>
                <path d="M10 22h36l-5 30H15L10 22z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round" fill="none"/>
                <path d="M46 27h5a7 7 0 010 14h-5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" fill="none"/>
                <path d="M22 14c0-3.5 3.5-3.5 3.5-7M31 14c0-3.5 3.5-3.5 3.5-7M40 14c0-3.5 3.5-3.5 3.5-7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" fill="none"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-[#3B2F2F] tracking-tight">BeanBelt</h1>
        <p class="text-sm text-[#7A6A5A] mt-1">Create your account</p>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="mb-5 bg-red-50 border border-red-200 rounded-2xl px-4 py-3 space-y-1">
            @foreach($errors->all() as $error)
                <p class="text-xs text-red-600 flex items-start gap-1.5">
                    <svg class="w-3.5 h-3.5 flex-shrink-0 mt-px" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $error }}
                </p>
            @endforeach
        </div>
    @endif

    {{-- Registration Form --}}
    <form action="/sign-up" method="POST" class="space-y-4">
        @csrf

        {{-- Name --}}
        <div>
            <label for="name" class="block text-xs font-semibold text-[#3B2F2F] mb-1.5 uppercase tracking-wide">
                Full Name
            </label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Your full name"
                required
                autocomplete="name"
                class="w-full h-12 px-4 rounded-2xl border border-[#D6C9B8] bg-white text-[#1A1A1A] text-sm
                       placeholder-[#B0A090] focus:outline-none focus:ring-2 focus:ring-[#C49A2A] focus:border-transparent
                       transition-all @error('name') border-red-400 @enderror"
            >
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-xs font-semibold text-[#3B2F2F] mb-1.5 uppercase tracking-wide">
                Email
            </label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="you@example.com"
                required
                autocomplete="email"
                class="w-full h-12 px-4 rounded-2xl border border-[#D6C9B8] bg-white text-[#1A1A1A] text-sm
                       placeholder-[#B0A090] focus:outline-none focus:ring-2 focus:ring-[#C49A2A] focus:border-transparent
                       transition-all @error('email') border-red-400 @enderror"
            >
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-xs font-semibold text-[#3B2F2F] mb-1.5 uppercase tracking-wide">
                Password
            </label>
            <div class="relative" x-data="{ showPass: false }">
                <input
                    :type="showPass ? 'text' : 'password'"
                    id="password"
                    name="password"
                    placeholder="Min. 8 characters"
                    required
                    autocomplete="new-password"
                    class="w-full h-12 px-4 pr-12 rounded-2xl border border-[#D6C9B8] bg-white text-[#1A1A1A] text-sm
                           placeholder-[#B0A090] focus:outline-none focus:ring-2 focus:ring-[#C49A2A] focus:border-transparent
                           transition-all @error('password') border-red-400 @enderror"
                >
                <button
                    type="button"
                    @click="showPass = !showPass"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-[#7A6A5A] hover:text-[#3B2F2F] transition-colors"
                    tabindex="-1"
                >
                    <svg x-show="!showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" style="display:none">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Confirm Password --}}
        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-[#3B2F2F] mb-1.5 uppercase tracking-wide">
                Confirm Password
            </label>
            <div class="relative" x-data="{ showPass2: false }">
                <input
                    :type="showPass2 ? 'text' : 'password'"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Re-enter your password"
                    required
                    autocomplete="new-password"
                    class="w-full h-12 px-4 pr-12 rounded-2xl border border-[#D6C9B8] bg-white text-[#1A1A1A] text-sm
                           placeholder-[#B0A090] focus:outline-none focus:ring-2 focus:ring-[#C49A2A] focus:border-transparent
                           transition-all"
                >
                <button
                    type="button"
                    @click="showPass2 = !showPass2"
                    class="absolute right-4 top-1/2 -translate-y-1/2 text-[#7A6A5A] hover:text-[#3B2F2F] transition-colors"
                    tabindex="-1"
                >
                    <svg x-show="!showPass2" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="showPass2" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" style="display:none">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Phone (optional) --}}
        <div>
            <label for="phone" class="block text-xs font-semibold text-[#3B2F2F] mb-1.5 uppercase tracking-wide">
                Phone <span class="text-[#7A6A5A] normal-case font-normal">(optional)</span>
            </label>
            <input
                type="tel"
                id="phone"
                name="phone"
                value="{{ old('phone') }}"
                placeholder="+66 XX XXX XXXX"
                autocomplete="tel"
                class="w-full h-12 px-4 rounded-2xl border border-[#D6C9B8] bg-white text-[#1A1A1A] text-sm
                       placeholder-[#B0A090] focus:outline-none focus:ring-2 focus:ring-[#C49A2A] focus:border-transparent
                       transition-all @error('phone') border-red-400 @enderror"
            >
        </div>

        {{-- Create Account Button --}}
        <button
            type="submit"
            class="w-full py-3.5 bg-[#C49A2A] text-white font-bold text-base rounded-full
                   hover:bg-[#b08820] active:scale-95 transform transition-all duration-150 shadow-md mt-2"
        >
            Create Account
        </button>
    </form>

    {{-- Divider --}}
    <div class="flex items-center my-6">
        <div class="flex-1 h-px bg-[#D6C9B8]"></div>
        <span class="mx-4 text-xs text-[#7A6A5A] font-medium">OR</span>
        <div class="flex-1 h-px bg-[#D6C9B8]"></div>
    </div>

    {{-- Social Buttons --}}
    <div class="space-y-3">

        {{-- Google --}}
        <button type="button"
                class="w-full h-12 flex items-center justify-center gap-3 rounded-full border border-[#D6C9B8]
                       bg-white text-[#1A1A1A] text-sm font-medium hover:bg-gray-50 active:scale-95
                       transform transition-all duration-150">
            <svg class="w-5 h-5" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
            </svg>
            Sign up with Google
        </button>

        {{-- Facebook --}}
        <button type="button"
                class="w-full h-12 flex items-center justify-center gap-3 rounded-full border border-[#D6C9B8]
                       bg-white text-[#1A1A1A] text-sm font-medium hover:bg-gray-50 active:scale-95
                       transform transition-all duration-150">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#1877F2">
                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
            </svg>
            Sign up with Facebook
        </button>

        {{-- Apple --}}
        <button type="button"
                class="w-full h-12 flex items-center justify-center gap-3 rounded-full border border-[#D6C9B8]
                       bg-white text-[#1A1A1A] text-sm font-medium hover:bg-gray-50 active:scale-95
                       transform transition-all duration-150">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="#000000">
                <path d="M12.152 6.896c-.948 0-2.415-1.078-3.96-1.04-2.04.027-3.91 1.183-4.961 3.014-2.117 3.675-.546 9.103 1.519 12.09 1.013 1.454 2.208 3.09 3.792 3.039 1.52-.065 2.09-.987 3.935-.987 1.831 0 2.35.987 3.96.948 1.637-.026 2.676-1.48 3.676-2.948 1.156-1.688 1.636-3.325 1.662-3.415-.039-.013-3.182-1.221-3.22-4.857-.026-3.04 2.48-4.494 2.597-4.559-1.429-2.09-3.623-2.324-4.39-2.376-2-.156-3.675 1.09-4.61 1.09zM15.53 3.83c.843-1.012 1.4-2.427 1.245-3.83-1.207.052-2.662.805-3.532 1.818-.78.896-1.454 2.338-1.273 3.714 1.338.104 2.715-.688 3.559-1.701"/>
            </svg>
            Sign up with Apple
        </button>
    </div>

    {{-- Footer --}}
    <p class="text-center text-sm text-[#7A6A5A] mt-8 pb-6">
        Already have an account?
        <a href="/sign-in" class="text-[#C49A2A] font-semibold hover:underline">Sign in</a>
    </p>

</div>
@endsection
