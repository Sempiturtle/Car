@extends('layouts.public')

@section('title', 'Our Services')

@section('content')
<!-- Services Hero -->
<section class="relative h-[40vh] flex items-center overflow-hidden pt-20">
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/workshop.jpg') }}" alt="AutoCheck Workshop" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-[#1b1b18] to-transparent"></div>
    </div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-white">
        <h1 class="text-5xl font-extrabold mb-4">Our Services</h1>
        <p class="text-xl text-gray-300 max-w-xl">Professional automotive care powered by advanced diagnostic technology.</p>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-extrabold text-[#1b1b18] mb-4">What AutoCheck Enterprises Offers</h2>
        <p class="text-gray-500 max-w-2xl mx-auto mb-16">Each service is handled by skilled technicians using modern diagnostic tools</p>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Service Card -->
            <div class="p-10 bg-gray-50 rounded-3xl text-left border border-gray-100 card-hover">
                <h3 class="text-xl font-bold mb-3 text-[#1b1b18]">Preventive Maintenance</h3>
                <p class="text-gray-600 text-sm">Regular scheduled maintenance to keep your vehicle in optimal condition</p>
            </div>
            <!-- Service Card -->
            <div class="p-10 bg-gray-50 rounded-3xl text-left border border-gray-100 card-hover">
                <h3 class="text-xl font-bold mb-3 text-[#1b1b18]">Engine Diagnostics</h3>
                <p class="text-gray-600 text-sm">Advanced diagnostic tools to identify and fix engine issues accurately</p>
            </div>
            <!-- Service Card -->
            <div class="p-10 bg-gray-50 rounded-3xl text-left border border-gray-100 card-hover">
                <h3 class="text-xl font-bold mb-3 text-[#1b1b18]">Electrical System</h3>
                <p class="text-gray-600 text-sm">Complete electrical system diagnostics and repairs</p>
            </div>
            <!-- Service Card -->
            <div class="p-10 bg-gray-50 rounded-3xl text-left border border-gray-100 card-hover">
                <h3 class="text-xl font-bold mb-3 text-[#1b1b18]">Brake & Suspension</h3>
                <p class="text-gray-600 text-sm">Safety-critical inspections and repairs for brakes and suspension</p>
            </div>
            <!-- Service Card -->
            <div class="p-10 bg-gray-50 rounded-3xl text-left border border-gray-100 card-hover">
                <h3 class="text-xl font-bold mb-3 text-[#1b1b18]">Oil Change Services</h3>
                <p class="text-gray-600 text-sm">Quick and professional oil changes with quality products</p>
            </div>
            <!-- Service Card -->
            <div class="p-10 bg-gray-50 rounded-3xl text-left border border-gray-100 card-hover">
                <h3 class="text-xl font-bold mb-3 text-[#1b1b18]">General Automotive</h3>
                <p class="text-gray-600 text-sm">Comprehensive vehicle inspections and safety check-ups</p>
            </div>
        </div>
    </div>
</section>
@endsection
