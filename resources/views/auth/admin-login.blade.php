@extends('layouts.public')

@section('title', 'Admin Login')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center bg-[#FDFDFC] py-12 px-4 sm:px-6 lg:px-8">
    <!-- Back to Home -->
    <div class="mb-6">
        <a href="/" class="flex items-center gap-2 text-[10px] font-black text-gray-400 uppercase tracking-widest hover:text-[#F53003] transition-colors">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Home
        </a>
    </div>

    <!-- Center Branding -->
    <div class="text-center mb-10">
        <div class="mb-6">
            <img src="{{ asset('images/logo.png') }}" alt="AutoCheck Logo" class="h-20 w-auto mx-auto rounded-2xl shadow-xl shadow-gray-200/50">
        </div>
        <h1 class="text-3xl font-black text-gray-900 tracking-tighter" style="font-family: 'Outfit', sans-serif;">AutoCheck Enterprises</h1>
        <p class="text-[10px] font-black text-[#F53003] mt-1 uppercase tracking-[0.2em]">Admin & Staff Portal</p>
    </div>

    <!-- Login Card -->
    <div class="w-full max-w-sm">
        <div class="bg-white rounded-[32px] shadow-2xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
            <div class="p-10 pb-6">
                <h2 class="text-xl font-black text-gray-900 mb-8 font-outfit leading-none">Login to Your Account</h2>
                
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Username -->
                    <div>
                        <label for="email" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Username</label>
                        <div class="relative group">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#F53003] transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </span>
                            <input id="email" type="text" name="email" :value="old('email')" required autofocus 
                                class="w-full bg-gray-50 border-gray-100 rounded-2xl pl-11 pr-4 py-4 text-sm font-bold focus:bg-white focus:border-[#F53003] focus:ring-4 focus:ring-red-500/5 transition-all outline-none text-gray-900 placeholder-gray-400"
                                placeholder="Enter your username">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 px-1">Password</label>
                        <div class="relative group">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#F53003] transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </span>
                            <input id="password" type="password" name="password" required 
                                class="w-full bg-gray-50 border-gray-100 rounded-2xl pl-11 pr-4 py-4 text-sm font-bold focus:bg-white focus:border-[#F53003] focus:ring-4 focus:ring-red-500/5 transition-all outline-none text-gray-900 placeholder-gray-400"
                                placeholder="Enter your password">
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Sign In Button -->
                    <button type="submit" class="w-full bg-[#1b1b18] hover:bg-black text-white font-black py-4 rounded-2xl transition-all shadow-xl shadow-black/10 text-[10px] uppercase tracking-[0.2em] flex items-center justify-center gap-2">
                        Sign In
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </form>
            </div>

            <!-- Demo Credentials (Theme Aligned) -->
            <div class="px-10 pb-10">
                <div class="bg-red-50 rounded-2xl p-5 border border-red-100">
                    <p class="text-[10px] font-black text-[#F53003] uppercase tracking-widest mb-3">Demo Credentials:</p>
                    <div class="space-y-2 text-[10px] text-gray-600 font-bold">
                        <div class="flex justify-between items-center">
                            <span>Admin:</span>
                            <span class="lowercase">admin / password</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Staff:</span>
                            <span class="lowercase">staff1 / password</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <p class="text-center text-[10px] font-bold text-gray-400 mt-10 lowercase">
            © 2026 AutoCheck Enterprises. All rights reserved.
        </p>
    </div>
</div>
@endsection
