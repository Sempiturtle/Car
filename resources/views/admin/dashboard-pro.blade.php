@extends('layouts.staff')

@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-12 pb-12">
    <!-- Pillar 3: Header Section -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="space-y-2">
            <h1 class="text-4xl font-black text-[#1e293b] tracking-tight" style="font-family: 'Outfit', sans-serif;">
                System Intelligence <span class="text-blue-600">Overview</span>
            </h1>
            <p class="text-base font-medium text-slate-500 max-w-2xl" style="font-family: 'Inter', sans-serif;">
                Real-time tracking for AutoCheck Enterprises. Monitor fleet health, customer engagement, and operational efficiency.
            </p>
        </div>
        <div class="flex items-center gap-4">
            <div class="flex -space-x-3 overflow-hidden">
                <div class="inline-block h-10 w-10 rounded-full ring-2 ring-white bg-blue-100 flex items-center justify-center text-[10px] font-black text-blue-600">SA</div>
                <div class="inline-block h-10 w-10 rounded-full ring-2 ring-white bg-purple-100 flex items-center justify-center text-[10px] font-black text-purple-600">JD</div>
            </div>
            <div class="h-10 w-px bg-slate-200 mx-2"></div>
            <div class="bg-white px-5 py-2.5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-3">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
                </span>
                <span class="text-[11px] font-black text-slate-900 uppercase tracking-widest" style="font-family: 'Inter', sans-serif;">Live Monitoring</span>
            </div>
        </div>
    </div>

    <!-- Pillar 2: Summary Stats cards (h-48, p-8, rounded-32) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <!-- Card 1: Customers -->
        <div class="bg-white p-8 rounded-[32px] border border-slate-100 card-shadow flex flex-col justify-between h-48 group hover:border-blue-500/20 hover:shadow-2xl hover:shadow-blue-500/5 transition-all duration-500 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                 <svg class="w-24 h-24 -mr-8 -mt-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
            </div>
            <div class="flex justify-between items-start relative z-10">
                <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center border border-blue-100/50 shadow-sm">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <span class="px-3 py-1 bg-green-50 text-green-600 text-[10px] font-black rounded-lg border border-green-100">+12%</span>
            </div>
            <div class="relative z-10">
                <p class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2" style="font-family: 'Inter', sans-serif;">Total Customers</p>
                <div class="flex items-baseline gap-2">
                    <h3 class="text-5xl font-black text-slate-900 leading-none" style="font-family: 'Outfit', sans-serif;">3</h3>
                    <span class="text-xs font-bold text-slate-400">active</span>
                </div>
            </div>
        </div>

        <!-- Card 2: Vehicles -->
        <div class="bg-white p-8 rounded-[32px] border border-slate-100 card-shadow flex flex-col justify-between h-48 group hover:border-green-500/20 hover:shadow-2xl hover:shadow-green-500/5 transition-all duration-500 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                 <svg class="w-24 h-24 -mr-8 -mt-8" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
            </div>
            <div class="flex justify-between items-start relative z-10">
                <div class="w-14 h-14 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center border border-green-100/50 shadow-sm">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                </div>
                <span class="px-3 py-1 bg-green-50 text-green-600 text-[10px] font-black rounded-lg border border-green-100">+8.4%</span>
            </div>
            <div class="relative z-10">
                <p class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2" style="font-family: 'Inter', sans-serif;">Total Vehicles</p>
                <div class="flex items-baseline gap-2">
                    <h3 class="text-5xl font-black text-slate-900 leading-none" style="font-family: 'Outfit', sans-serif;">4</h3>
                    <span class="text-xs font-bold text-slate-400">tracked</span>
                </div>
            </div>
        </div>

        <!-- Card 3: Services -->
        <div class="bg-white p-8 rounded-[32px] border border-slate-100 card-shadow flex flex-col justify-between h-48 group hover:border-purple-500/20 hover:shadow-2xl hover:shadow-purple-500/5 transition-all duration-500 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-10 transition-opacity">
                 <svg class="w-24 h-24 -mr-8 -mt-8" fill="currentColor" viewBox="0 0 24 24"><path d="M19.43 12.98c.04-.32.07-.64.07-.98 0-.34-.03-.66-.07-.98l2.11-1.65c.19-.15.24-.42.12-.64l-2-3.46c-.12-.22-.39-.3-.61-.22l-2.49 1a8.5 8.5 0 0 0-1.69-.98l-.38-2.65C14.46 3.16 14.25 3 14 3h-4c-.25 0-.46.16-.5.4l-.38 2.65c-.61.24-1.17.57-1.69.98l-2.49-1c-.22-.08-.49 0-.61.22l-2 3.46c-.13.22-.07.49.12.64l2.11 1.65c-.04.32-.07.65-.07.98 0 .33.03.66.07.98l-2.11 1.65c-.19.15-.24.42-.12.64l2 3.46c.12.22.39.3.61.22l2.49-1c.52.4 1.08.73 1.69.98l.38 2.65c.03.24.24.4.5.4h4c.25 0 .46-.16.5-.4l.38-2.65c.61-.24 1.17-.57 1.69-.98l2.49 1c.22.08.49 0 .61-.22l2-3.46c.12-.22.07-.49-.12-.64l-2.11-1.65zM12 15.5c-1.93 0-3.5-1.57-3.5-3.5s1.57-3.5 3.5-3.5 3.5 1.57 3.5 3.5-1.57 3.5-3.5 3.5z"/></svg>
            </div>
            <div class="flex justify-between items-start relative z-10">
                <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center border border-purple-100/50 shadow-sm">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m12 4a2 2 0 100-4m0 4a2 2 0 110-4m-6 0a2 2 0 100-4m0 4a2 2 0 110-4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m12 0a2 2 0 100-4m0 4a2 2 0 110-4"></path></svg>
                </div>
                <span class="px-3 py-1 bg-slate-50 text-slate-400 text-[10px] font-black rounded-lg border border-slate-100">STABLE</span>
            </div>
            <div class="relative z-10">
                <p class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2" style="font-family: 'Inter', sans-serif;">Total Services</p>
                <div class="flex items-baseline gap-2">
                    <h3 class="text-5xl font-black text-slate-900 leading-none" style="font-family: 'Outfit', sans-serif;">5</h3>
                    <span class="text-xs font-bold text-slate-400">completed</span>
                </div>
            </div>
        </div>

        <!-- Card 4: Emails -->
        <div class="bg-[#1b1b18] p-8 rounded-[32px] border border-slate-800 shadow-2xl flex flex-col justify-between h-48 group hover:-translate-y-1 transition-all duration-500 relative overflow-hidden">
             <div class="absolute top-0 right-0 p-4 opacity-10">
                 <svg class="w-24 h-24 -mr-8 -mt-8 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
            </div>
            <div class="flex justify-between items-start relative z-10">
                <div class="w-14 h-14 bg-blue-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/40">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <span class="px-3 py-1 bg-white/10 text-white text-[10px] font-black rounded-lg border border-white/10">DISPATCHED</span>
            </div>
            <div class="relative z-10">
                <p class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2" style="font-family: 'Inter', sans-serif;">Alerts Sent</p>
                <div class="flex items-baseline gap-2">
                    <h3 class="text-5xl font-black text-white leading-none" style="font-family: 'Outfit', sans-serif;">2</h3>
                    <span class="text-xs font-bold text-slate-500">24h window</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Pillar 5: Large containers with rounded-40 -->
    <div class="bg-white p-10 rounded-[40px] border border-slate-100 shadow-sm relative overflow-hidden">
        <!-- Decoration Gradient -->
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 via-purple-500 to-green-500"></div>
        
        <div class="flex items-center justify-between mb-10">
            <div class="space-y-1">
                <h3 class="text-[12px] font-black text-slate-900 uppercase tracking-[0.4em] leading-none" style="font-family: 'Inter', sans-serif;">Maintenance Velocity Index</h3>
                <p class="text-sm font-medium text-slate-400">Fleet-wide status distribution</p>
            </div>
            <button class="text-[10px] font-black text-blue-600 uppercase tracking-widest bg-blue-50 px-5 py-2.5 rounded-xl border border-blue-100 hover:bg-blue-600 hover:text-white transition-all">Generate Full Audit</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <!-- Normal -->
            <div class="bg-slate-50/50 p-10 rounded-[32px] border border-slate-100 flex flex-col justify-between h-60 hover:border-green-500/30 transition-all group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center shadow-sm border border-slate-100 text-green-500 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Operational</span>
                </div>
                <div>
                    <h4 class="text-7xl font-black text-slate-900 leading-none mb-3" style="font-family: 'Outfit', sans-serif;">2</h4>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">Scheduled for Future</p>
                </div>
            </div>

            <!-- Warning -->
            <div class="bg-slate-50/50 p-10 rounded-[32px] border border-slate-100 flex flex-col justify-between h-60 hover:border-orange-500/30 transition-all group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center shadow-sm border border-slate-100 text-orange-500 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Attention Due</span>
                </div>
                <div>
                    <h4 class="text-7xl font-black text-slate-900 leading-none mb-3" style="font-family: 'Outfit', sans-serif;">0</h4>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em]">Impending Deadlines</p>
                </div>
            </div>

            <!-- Critical -->
            <div class="bg-[#fff1f1] p-10 rounded-[32px] border border-red-100 flex flex-col justify-between h-60 hover:border-red-500/30 transition-all group">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center shadow-sm border border-red-100 text-red-500 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <span class="text-xs font-black text-red-600 uppercase tracking-[0.2em]">Violations</span>
                </div>
                <div>
                    <h4 class="text-7xl font-black text-red-600 leading-none mb-3" style="font-family: 'Outfit', sans-serif;">2</h4>
                    <p class="text-[10px] font-bold text-red-400 uppercase tracking-[0.2em]">Critical Systems Failed</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Pillar 4: List Symmetry and Vertical Centering -->
    <div class="grid lg:grid-cols-2 gap-10">
        <!-- Attention List -->
        <div class="bg-white rounded-[40px] overflow-hidden border border-slate-100 shadow-sm">
            <div class="p-10 border-b border-slate-50 bg-slate-50/30 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-2.5 h-2.5 rounded-full bg-red-500"></div>
                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-[0.3em]" style="font-family: 'Inter', sans-serif;">Engine Critical Alerts</h3>
                </div>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">2 Units Requiring Action</span>
            </div>
            <div class="divide-y divide-slate-50 px-10">
                <!-- Vehicle 1 -->
                <div class="py-10 flex items-center justify-between group cursor-pointer">
                    <div class="flex items-center gap-8">
                        <div class="w-20 h-20 rounded-3xl bg-slate-50 flex items-center justify-center border border-slate-100 text-slate-300 group-hover:text-red-500 transition-colors">
                            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                        </div>
                        <div class="space-y-2">
                             <div class="flex items-center gap-3">
                                <h4 class="text-2xl font-black text-slate-900 tracking-tight" style="font-family: 'Outfit', sans-serif;">DEF-9012</h4>
                                <span class="px-3 py-1 bg-red-50 text-red-600 text-[9px] font-black rounded-lg border border-red-100 uppercase tracking-widest">Immediate Service</span>
                            </div>
                            <p class="text-base font-bold text-slate-400 leading-none">Ford Explorer (2021) • <span class="text-slate-900">Sarah Williams</span></p>
                        </div>
                    </div>
                    <div class="text-right space-y-2">
                        <p class="text-sm font-black text-red-600 uppercase tracking-widest" style="font-family: 'Inter', sans-serif;">+4 Days Over</p>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em]">Expired: Jan 30</p>
                    </div>
                </div>

                <!-- Vehicle 2 -->
                <div class="py-10 flex items-center justify-between group cursor-pointer">
                    <div class="flex items-center gap-8">
                        <div class="w-20 h-20 rounded-3xl bg-slate-50 flex items-center justify-center border border-slate-100 text-slate-300 group-hover:text-red-500 transition-colors">
                            <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99z"/></svg>
                        </div>
                        <div class="space-y-2">
                             <div class="flex items-center gap-3">
                                <h4 class="text-2xl font-black text-slate-900 tracking-tight" style="font-family: 'Outfit', sans-serif;">GHI-3456</h4>
                                <span class="px-3 py-1 bg-red-50 text-red-600 text-[9px] font-black rounded-lg border border-red-100 uppercase tracking-widest">Impounded/Hold</span>
                            </div>
                            <p class="text-base font-bold text-slate-400 leading-none">Chevrolet Malibu (2018) • <span class="text-slate-900">Michael Brown</span></p>
                        </div>
                    </div>
                    <div class="text-right space-y-2">
                        <p class="text-sm font-black text-red-600 uppercase tracking-widest" style="font-family: 'Inter', sans-serif;">+19 Days Over</p>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em]">Expired: Jan 15</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Logs -->
        <div class="bg-[#1b1b18] rounded-[40px] overflow-hidden border border-slate-800 shadow-2xl">
            <div class="p-10 border-b border-slate-800/50 bg-white/5 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-2.5 h-2.5 rounded-full bg-blue-500"></div>
                    <h3 class="text-sm font-black text-white uppercase tracking-[0.3em]" style="font-family: 'Inter', sans-serif;">Operational Service Log</h3>
                </div>
                <button class="text-[10px] font-black text-slate-500 hover:text-white uppercase tracking-widest transition-colors">View All History</button>
            </div>
            <div class="divide-y divide-slate-800/50 px-10">
                <!-- Log 1 -->
                <div class="py-10 flex items-center justify-between group">
                    <div class="flex items-center gap-8">
                        <div class="w-20 h-20 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-blue-500 group-hover:bg-blue-600 group-hover:text-white transition-all">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div class="space-y-2">
                            <h4 class="text-xl font-black text-white tracking-tight" style="font-family: 'Outfit', sans-serif;">ABC-1234 <span class="text-slate-600 mx-2">/</span> <span class="text-blue-500">Oil Change</span></h4>
                            <div class="flex items-center gap-4">
                                <span class="text-[11px] font-black text-slate-500 uppercase tracking-widest">Client: Robert Johnson</span>
                                <span class="h-3 w-px bg-slate-800"></span>
                                <span class="text-[11px] font-black text-slate-500 uppercase tracking-widest">Tech: #8821</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right space-y-1">
                        <p class="text-3xl font-black text-white" style="font-family: 'Outfit', sans-serif;">₱2,500</p>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Sync: Dec 15</p>
                    </div>
                </div>

                <!-- Log 2 -->
                <div class="py-10 flex items-center justify-between group">
                    <div class="flex items-center gap-8">
                        <div class="w-20 h-20 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-blue-500 group-hover:bg-blue-600 group-hover:text-white transition-all">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div class="space-y-2">
                            <h4 class="text-xl font-black text-white tracking-tight" style="font-family: 'Outfit', sans-serif;">ABC-1234 <span class="text-slate-600 mx-2">/</span> <span class="text-blue-500">Brake Inspection</span></h4>
                            <div class="flex items-center gap-4">
                                <span class="text-[11px] font-black text-slate-500 uppercase tracking-widest">Client: Robert Johnson</span>
                                <span class="h-3 w-px bg-slate-800"></span>
                                <span class="text-[11px] font-black text-slate-500 uppercase tracking-widest">Tech: #8821</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right space-y-1">
                        <p class="text-3xl font-black text-white" style="font-family: 'Outfit', sans-serif;">₱3,500</p>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Sync: Nov 10</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
