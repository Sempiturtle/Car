@extends('layouts.public')

@section('title', 'About Us')

@section('content')
<section class="py-24 pt-32 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="relative">
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-red-50 rounded-full blur-3xl opacity-60"></div>
                <div class="relative z-10 glass p-8 rounded-3xl border border-gray-100 shadow-2xl">
                    <h2 class="text-3xl font-bold mb-6 text-[#1b1b18]">About AutoCheck Enterprises</h2>
                    <p class="text-gray-600 mb-6 leading-relaxed text-sm">
                        AutoCheck Enterprises is a trusted automotive service provider located along Aguinaldo Highway, Dasmariñas, Cavite. Established in 2017 by Mr. Mark Paul Colocado, the company has grown from a small vehicle parts business into a full-service automotive maintenance and repair shop.
                    </p>
                    <p class="text-gray-600 mb-6 leading-relaxed text-sm">
                        With a strong commitment to quality, safety, and customer satisfaction, AutoCheck Enterprises delivers reliable solutions to meet the growing demands of vehicle owners in the community.
                    </p>
                    <div class="grid grid-cols-2 gap-6 mt-10">
                        <div class="p-4 bg-gray-50 rounded-2xl">
                            <div class="text-3xl font-bold text-[#F53003] mb-1">7+</div>
                            <div class="text-xs text-gray-500 font-medium leading-tight">Years of Service Excellence</div>
                        </div>
                        <div class="p-4 bg-gray-50 rounded-2xl">
                            <div class="text-3xl font-bold text-[#F53003] mb-1">100%</div>
                            <div class="text-xs text-gray-500 font-medium leading-tight">Transparency & Integrity</div>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <h3 class="text-2xl font-bold mb-6 italic text-[#F53003]">"Our goal is providing professional, reliable, and honest automotive services."</h3>
                <p class="text-gray-600 mb-8 leading-relaxed">
                    We understand the importance of vehicles in everyday life—whether for work, business, or personal use. That is why AutoCheck is committed to extending vehicle lifespan, improving performance, and ensuring road safety.
                </p>
                <p class="text-gray-600 mb-8 leading-relaxed">
                    From a single-branch service provider, AutoCheck Enterprises has built a solid reputation based on transparency, integrity, and customer care. We continuously adapt to new automotive technologies to remain competitive in the ever-evolving automotive industry.
                </p>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full border-2 border-[#F53003] p-1">
                        <div class="w-full h-full bg-[#F53003] rounded-full"></div>
                    </div>
                    <div>
                        <div class="font-bold text-[#1b1b18]">Mark Paul Colocado</div>
                        <div class="text-sm text-gray-500">Founder & Proprietor</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
