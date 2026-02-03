@extends('layouts.staff')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-12">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-4xl font-black text-gray-900 leading-none font-outfit">Dashboard Overview</h2>
            <p class="text-sm font-medium text-gray-500 mt-3 tracking-tight">Real-time monitoring of fleet health and service operations.</p>
        </div>
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-3 bg-white px-5 py-2.5 rounded-2xl border border-gray-100 shadow-sm">
                <span class="w-2.5 h-2.5 rounded-full bg-green-500 animate-pulse"></span>
                <span class="text-[10px] font-black text-gray-900 uppercase tracking-widest">System Operational</span>
            </div>
            <button class="bg-gray-900 text-white px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-xl shadow-black/10 hover:bg-black transition-all">
                Export Data
            </button>
        </div>
    </div>

    <!-- Summary Stats cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
        <!-- Total Customers -->
        <div class="bg-white p-8 rounded-[32px] border border-gray-100 shadow-sm flex flex-col justify-between h-48 group hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50/50 rounded-full blur-2xl group-hover:bg-blue-100/50 transition-colors"></div>
            <div class="flex justify-between items-start relative z-10">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354l1.1.274a2 2 0 002.348 1.487l.453-.113a2.001 2.001 0 011.054 3.86l-.454.113a2 2 0 00-1.487 2.347l.274 1.1a2 2 0 01-3.86 1.054l-.274-1.1a2 2 0 00-2.347-1.487l-.453.113a2.001 2.001 0 01-1.054-3.86l.454-.113a2 2 0 001.487-2.347l-.274-1.1a2 2 0 013.86-1.054z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <div class="flex items-center gap-1 text-green-500 font-black text-[10px] bg-green-50 px-2 py-1 rounded-lg">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6z"></path></svg>
                    +12.5%
                </div>
            </div>
            <div class="relative z-10">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 px-1">Total Customers</p>
                <h3 class="text-4xl font-black text-gray-900 leading-none font-outfit">1,284</h3>
            </div>
        </div>

        <!-- Managed Vehicles -->
        <div class="bg-white p-8 rounded-[32px] border border-gray-100 shadow-sm flex flex-col justify-between h-48 group hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-orange-50/50 rounded-full blur-2xl group-hover:bg-orange-100/50 transition-colors"></div>
            <div class="flex justify-between items-start relative z-10">
                <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                </div>
                <div class="flex items-center gap-1 text-green-500 font-black text-[10px] bg-green-50 px-2 py-1 rounded-lg">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6z"></path></svg>
                    +8.2%
                </div>
            </div>
            <div class="relative z-10">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 px-1">Managed Vehicles</p>
                <h3 class="text-4xl font-black text-gray-900 leading-none font-outfit">2,456</h3>
            </div>
        </div>

        <!-- Services This Month -->
        <div class="bg-white p-8 rounded-[32px] border border-gray-100 shadow-sm flex flex-col justify-between h-48 group hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-purple-50/50 rounded-full blur-2xl group-hover:bg-purple-100/50 transition-colors"></div>
            <div class="flex justify-between items-start relative z-10">
                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                </div>
                <div class="flex items-center gap-1 text-red-500 font-black text-[10px] bg-red-50 px-2 py-1 rounded-lg">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6z"></path></svg>
                    -4.1%
                </div>
            </div>
            <div class="relative z-10">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 px-1">Monthly Services</p>
                <h3 class="text-4xl font-black text-gray-900 leading-none font-outfit">482</h3>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-[#1b1b18] p-8 rounded-[32px] shadow-2xl flex flex-col justify-between h-48 group hover:shadow-orange-500/10 hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-[#F53003]/20 rounded-full blur-2xl group-hover:bg-[#F53003]/30 transition-colors"></div>
            <div class="flex justify-between items-start relative z-10">
                <div class="w-12 h-12 bg-white/10 text-white rounded-2xl flex items-center justify-center border border-white/10">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="flex items-center gap-1 text-[#F53003] font-black text-[10px] bg-[#F53003]/10 px-2 py-1 rounded-lg border border-[#F53003]/20">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6z"></path></svg>
                    +24.3%
                </div>
            </div>
            <div class="relative z-10">
                <p class="text-[10px] font-black text-gray-500 uppercase tracking-[0.2em] mb-2 px-1">Gross Revenue</p>
                <h3 class="text-4xl font-black text-white leading-none font-outfit">₱9.2M</h3>
            </div>
        </div>
    </div>

    <!-- Maintenance Status Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Up to Date -->
        <div class="bg-emerald-50/50 border border-emerald-100 p-10 rounded-[40px] flex items-center gap-8 group hover:bg-emerald-50 transition-colors">
            <div class="w-20 h-20 bg-emerald-500 text-white rounded-[28px] flex items-center justify-center shadow-lg shadow-emerald-500/20 group-hover:scale-105 transition-transform">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h4 class="text-4xl font-black text-emerald-900 font-outfit tracking-tighter">1,842</h4>
                <p class="text-xs font-black text-emerald-600 uppercase tracking-widest mt-1">Vehicles Safe</p>
            </div>
        </div>

        <!-- Upcoming -->
        <div class="bg-amber-50/50 border border-amber-100 p-10 rounded-[40px] flex items-center gap-8 group hover:bg-amber-50 transition-colors">
            <div class="w-20 h-20 bg-amber-500 text-white rounded-[28px] flex items-center justify-center shadow-lg shadow-amber-500/20 group-hover:scale-105 transition-transform">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h4 class="text-4xl font-black text-amber-900 font-outfit tracking-tighter">412</h4>
                <p class="text-xs font-black text-amber-600 uppercase tracking-widest mt-1">Services Next Week</p>
            </div>
        </div>

        <!-- Overdue -->
        <div class="bg-rose-50/50 border border-rose-100 p-10 rounded-[40px] flex items-center gap-8 group hover:bg-rose-50 transition-colors">
            <div class="w-20 h-20 bg-rose-500 text-white rounded-[28px] flex items-center justify-center shadow-lg shadow-rose-500/20 group-hover:scale-105 transition-transform">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div>
                <h4 class="text-4xl font-black text-rose-900 font-outfit tracking-tighter">202</h4>
                <p class="text-xs font-black text-rose-600 uppercase tracking-widest mt-1">Alerts Pending</p>
            </div>
        </div>
    </div>

    <!-- Operational Lists -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-10">
        <!-- Attention List -->
        <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-8 border-b border-gray-50 flex items-center justify-between">
                <h4 class="text-lg font-black text-gray-900 font-outfit">Vehicles Requiring Attention</h4>
                <a href="#" class="text-[10px] font-black text-rose-500 uppercase tracking-widest hover:underline">View All Critical</a>
            </div>
            <div class="divide-y divide-gray-50">
                @foreach([
                    ['plate' => 'ABC-1234', 'owner' => 'Robert Johnson', 'overdue' => 'Engine Oil', 'days' => 12],
                    ['plate' => 'XYZ-9087', 'owner' => 'Maria Santos', 'overdue' => 'Brake Fluid', 'days' => 8],
                    ['plate' => 'TYU-4432', 'owner' => 'Carlos Dizon', 'overdue' => 'Tire Rotation', 'days' => 5],
                    ['plate' => 'PHL-1100', 'owner' => 'Elena Cruz', 'overdue' => 'Battery Check', 'days' => 3],
                ] as $item)
                <div class="p-6 flex items-center justify-between hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-5">
                        <div class="w-14 h-10 bg-gray-900 text-white rounded-lg flex items-center justify-center font-black text-xs tracking-tighter border-2 border-gray-800">
                            {{ $item['plate'] }}
                        </div>
                        <div>
                            <p class="text-sm font-black text-gray-900 leading-none">{{ $item['owner'] }}</p>
                            <p class="text-[10px] font-bold text-rose-500 uppercase tracking-widest mt-2">{{ $item['overdue'] }} Overdue</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-black text-rose-900 leading-none">{{ $item['days'] }} Days</p>
                        <p class="text-[9px] font-bold text-gray-400 uppercase mt-2">Delayed</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Services -->
        <div class="bg-white rounded-[40px] border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-8 border-b border-gray-50 flex items-center justify-between">
                <h4 class="text-lg font-black text-gray-900 font-outfit">Recent Services</h4>
                <a href="#" class="text-[10px] font-black text-blue-500 uppercase tracking-widest hover:underline">Full History</a>
            </div>
            <div class="divide-y divide-gray-50">
                @foreach([
                    ['type' => 'Full PMS', 'vehicle' => 'Toyota Fortuner', 'price' => '₱12,450', 'time' => '2 hrs ago'],
                    ['type' => 'Oil Change', 'vehicle' => 'Honda Civic', 'price' => '₱3,800', 'time' => '4 hrs ago'],
                    ['type' => 'Brake Repair', 'vehicle' => 'Mitsubishi Montero', 'price' => '₱8,200', 'time' => 'Yesterday'],
                    ['type' => 'Tire Alignment', 'vehicle' => 'Ford Ranger', 'price' => '₱2,100', 'time' => 'Yesterday'],
                ] as $item)
                <div class="p-6 flex items-center justify-between hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-5">
                        <div class="w-12 h-12 bg-gray-50 text-gray-400 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 10c-1.397 0-2.731-.239-3.974-.682m11.416 0A12.02 12.02 0 003 12c0 3.84 1.79 7.27 4.584 9.518m11.416-13.534A12.02 12.02 0 003 12c0-3.84 1.79-7.27 4.584-9.518"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-black text-gray-900 leading-none">{{ $item['type'] }}</p>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">{{ $item['vehicle'] }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-black text-gray-900 leading-none">{{ $item['price'] }}</p>
                        <p class="text-[9px] font-bold text-gray-400 uppercase mt-2">{{ $item['time'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
