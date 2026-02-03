@extends('layouts.public')

@section('title', 'Announcements')

@section('content')
<section class="py-24 pt-32 bg-gray-50 min-h-[70vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-4">
            <div>
                <h2 class="text-4xl font-extrabold text-[#1b1b18] mb-4">Announcements & Updates</h2>
                <p class="text-gray-500">Stay informed with the latest news and maintenance tips from AutoCheck.</p>
            </div>
            <div class="text-sm text-gray-400 font-medium italic">
                (Managed by system administrators)
            </div>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Announcement Item -->
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 card-hover">
                <div class="w-12 h-12 bg-red-50 text-[#F53003] rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold mb-4 text-[#1b1b18]">Scheduled Maintenance Advisory</h3>
                <p class="text-gray-600">Regular vehicle check-ups help prevent major repairs. Book your service today!</p>
            </div>

            <!-- Announcement Item -->
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 card-hover">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
                </div>
                <h3 class="text-xl font-bold mb-4 text-[#1b1b18]">New Diagnostic Tools</h3>
                <p class="text-gray-600">AutoCheck now uses advanced automotive diagnostic equipment for more accurate results.</p>
            </div>

            <!-- Announcement Item -->
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 card-hover">
                <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold mb-4 text-[#1b1b18]">Holiday Service Reminder</h3>
                <p class="text-gray-600">Please check our updated service schedule during holidays.</p>
            </div>
        </div>
    </div>
</section>
@endsection
