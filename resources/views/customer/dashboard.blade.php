@extends('layouts.app')

@section('header')
    <h2 class="font-black text-3xl text-gray-900 leading-tight font-outfit">
        {{ __('Welcome back, Robert!') }}
    </h2>
@endsection

@section('content')
<div class="py-12 space-y-12">
    <!-- Top Stats / Hero -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Next Service Card -->
        <div class="lg:col-span-2 bg-gradient-to-br from-gray-900 to-gray-800 rounded-[40px] p-10 text-white relative overflow-hidden shadow-2xl">
            <div class="absolute top-0 right-0 w-64 h-64 bg-[#F53003] rounded-full blur-[120px] opacity-20 translate-x-1/2 -translate-y-1/2"></div>
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 backdrop-blur-md rounded-full text-[10px] font-black uppercase tracking-widest mb-6 border border-white/10">
                    Next Recommended Service
                </div>
                <h3 class="text-4xl font-black font-outfit mb-4">Total Quartz Engine Oil Change</h3>
                <p class="text-gray-400 max-w-md mb-8">Maintain your Toyota Fortuner's peak performance with our specialized technical oil replacement service.</p>
                <div class="flex items-center gap-12">
                    <div>
                        <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest mb-2">Target Date</p>
                        <p class="text-xl font-black">March 12, 2026</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest mb-2">Countdown</p>
                        <p class="text-xl font-black text-[#F53003]">38 Days Remaining</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Selected Vehicle -->
        <div class="bg-white rounded-[40px] p-10 border border-gray-100 shadow-sm flex flex-col justify-between group hover:shadow-xl transition-all">
            <div class="flex items-center justify-between mb-8">
                <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                </div>
                <span class="px-3 py-1 bg-green-50 text-green-600 rounded-lg text-[10px] font-black uppercase tracking-widest">Active Fleet</span>
            </div>
            <div>
                <p class="text-sm font-black text-gray-400 mb-1 leading-none uppercase tracking-wide">Primary Vehicle</p>
                <h4 class="text-3xl font-black text-gray-900 font-outfit">Toyota Fortuner</h4>
                <div class="mt-4 inline-flex items-center gap-2 px-3 py-1.5 bg-gray-900 text-white rounded-lg text-[10px] font-black uppercase tracking-tighter shadow-lg shadow-black/10">
                    ABC-1234
                </div>
            </div>
            <button class="mt-10 w-full py-4 border-2 border-dashed border-gray-200 rounded-2xl text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-gray-900 hover:border-gray-900 transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                Switch Vehicle
            </button>
        </div>
    </div>

    <!-- Health Overview & Service History -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Service History -->
        <div class="lg:col-span-2 bg-white rounded-[40px] border border-gray-100 shadow-sm overflow-hidden flex flex-col">
            <div class="p-10 border-b border-gray-50 flex items-center justify-between shrink-0">
                <h4 class="text-xl font-black text-gray-900 font-outfit tracking-tight">Service History</h4>
                <a href="#" class="text-[10px] font-black text-[#F53003] uppercase tracking-widest hover:underline">Download PDF Reports</a>
            </div>
            <div class="flex-1 overflow-y-auto no-scrollbar">
                <div class="divide-y divide-gray-50">
                    @foreach([
                        ['service' => 'PMS 40,000KM', 'date' => 'Jan 02, 2026', 'price' => '₱14,200', 'type' => 'Standard'],
                        ['service' => 'Brake Fluid Replacement', 'date' => 'Nov 12, 2025', 'price' => '₱2,100', 'type' => 'Maintenance'],
                        ['service' => 'Aircon Cleaning & Freon', 'date' => 'Sep 05, 2025', 'price' => '₱4,800', 'type' => 'Service'],
                        ['service' => 'Tire Rotation & Balance', 'date' => 'Jul 20, 2025', 'price' => '₱1,200', 'type' => 'Quick Fix'],
                    ] as $history)
                    <div class="p-8 flex items-center justify-between hover:bg-gray-50 transition-all group">
                        <div class="flex items-center gap-6">
                            <div class="w-12 h-12 bg-gray-50 text-gray-400 rounded-2xl flex items-center justify-center group-hover:bg-white group-hover:shadow-sm transition-all">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-black text-gray-900 leading-none">{{ $history['service'] }}</p>
                                <p class="text-[10px] font-bold text-gray-400 mt-2 uppercase tracking-wide">{{ $history['date'] }} • {{ $history['type'] }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-black text-gray-900 leading-none">{{ $history['price'] }}</p>
                            <span class="text-[9px] font-black text-emerald-500 uppercase tracking-widest mt-2 block">Completed</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Alerts & Reminders -->
        <div class="space-y-8">
            <div class="bg-white rounded-[40px] p-8 border border-gray-100 shadow-sm">
                <h4 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-6">Service Health</h4>
                <div class="space-y-6">
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Engine Oil Life</span>
                            <span class="text-[10px] font-black text-gray-900 uppercase">24%</span>
                        </div>
                        <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-[#F53003] h-full rounded-full" style="width: 24%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Brake Pad Life</span>
                            <span class="text-[10px] font-black text-gray-900 uppercase">68%</span>
                        </div>
                        <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-amber-500 h-full rounded-full" style="width: 68%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Tire Condition</span>
                            <span class="text-[10px] font-black text-gray-900 uppercase">82%</span>
                        </div>
                        <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-emerald-500 h-full rounded-full" style="width: 82%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Promotion Card -->
            <div class="bg-[#F53003] rounded-[40px] p-8 text-white shadow-xl shadow-red-500/20 group relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-2xl -translate-y-1/2 translate-x-1/2"></div>
                <h4 class="text-xl font-black font-outfit mb-2 relative z-10">Tire Sale!</h4>
                <p class="text-white/70 text-sm mb-6 relative z-10">Get 20% off on all Michelin replacements this weekend.</p>
                <a href="#" class="px-5 py-2.5 bg-white text-[#F53003] rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-gray-100 transition-all block text-center relative z-10">Claim Coupon</a>
            </div>
        </div>
    </div>
</div>
@endsection
