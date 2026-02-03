@extends('layouts.public')

@section('title', 'Welcome')

@section('content')
<!-- Hero Section -->
<header class="relative min-h-[90vh] flex items-center pt-20 overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/hero.png') }}" alt="AutoCheck Workshop" class="w-full h-full object-cover">
        <div class="absolute inset-0 hero-gradient"></div>
    </div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-500/10 border border-red-500/20 text-red-400 text-xs font-bold uppercase tracking-wider mb-6">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                </span>
                Trusted Since 2017
            </div>
            <h1 class="text-5xl md:text-7xl font-extrabold text-white leading-tight mb-6">
                Welcome to <span class="text-[#F53003]">AutoCheck</span> Enterprises
            </h1>
            <p class="text-xl text-gray-300 mb-10 leading-relaxed">
                Your Trusted Automotive Service Provider in Dasmariñas, Cavite. We combine technology and expertise to keep your vehicle in peak condition.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('services') }}" class="px-8 py-4 bg-[#F53003] text-white rounded-full font-bold text-lg hover:bg-[#D42902] transition-all shadow-xl shadow-red-500/30 text-center">Explore Services</a>
                <a href="{{ route('about') }}" class="px-8 py-4 bg-white/10 backdrop-blur-md text-white border border-white/20 rounded-full font-bold text-lg hover:bg-white/20 transition-all text-center">Learn More</a>
            </div>
            <div class="mt-12 flex items-center gap-4 text-gray-400 text-sm">
                <svg class="w-5 h-5 text-[#F53003]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Aguinaldo Highway, Dasmariñas, Cavite
            </div>
        </div>
    </div>
</header>

<!-- Digital tracking system Features -->
<section class="py-24 bg-[#1b1b18] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-20 items-center">
            <div>
                <h2 class="text-4xl font-extrabold mb-6 leading-tight">Digital Tracking System <span class="text-[#F53003]">Features</span></h2>
                <p class="text-gray-400 mb-12 text-lg">Technology-driven solutions for improved efficiency and customer satisfaction.</p>
                
                <div class="space-y-8">
                    <div class="flex gap-6">
                        <div class="shrink-0 w-12 h-12 bg-[#F53003]/20 text-[#F53003] rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-2">Plate Number-Based Records</h3>
                            <p class="text-gray-400">Easy vehicle identification and complete maintenance history at your fingertips.</p>
                        </div>
                    </div>
                    <div class="flex gap-6">
                        <div class="shrink-0 w-12 h-12 bg-[#F53003]/20 text-[#F53003] rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-2">Maintenance Tracking</h3>
                            <p class="text-gray-400">Automated scheduling based on service intervals and dates to ensure you never miss a check-up.</p>
                        </div>
                    </div>
                    <div class="flex gap-6">
                        <div class="shrink-0 w-12 h-12 bg-[#F53003]/20 text-[#F53003] rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-2">Email Reminders</h3>
                            <p class="text-gray-400">Automated notifications via Gmail for upcoming maintenance tasks.</p>
                        </div>
                    </div>
                    <div class="flex gap-6">
                        <div class="shrink-0 w-12 h-12 bg-[#F53003]/20 text-[#F53003] rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold mb-2">Reports & Monitoring</h3>
                            <p class="text-gray-400">Comprehensive dashboard with data backup and robust security measures.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="absolute inset-0 bg-red-500/20 blur-[120px] rounded-full"></div>
                <div class="relative glass bg-white/5 border-white/10 p-1 rounded-3xl overflow-hidden shadow-2xl">
                     <img src="{{ asset('images/workshop.jpg') }}" alt="System Preview" class="rounded-[22px] transition-all duration-700">
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
