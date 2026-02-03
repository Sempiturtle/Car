<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'AutoCheck Enterprises') | Vehicle Maintenance Tracking</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|outfit:400,500,600,700" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap');
            
            :root {
                --accent: #F53003;
                --accent-dark: #D42902;
            }

            body {
                font-family: 'Inter', sans-serif;
                background-color: #FDFDFC;
                color: #1b1b18;
            }

            h1, h2, h3, h4, h5, h6 {
                font-family: 'Outfit', sans-serif;
            }

            .glass {
                background: rgba(255, 255, 255, 0.7);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.3);
            }
            
            .hero-gradient {
                background: linear-gradient(135deg, rgba(27, 27, 24, 0.95) 0%, rgba(27, 27, 24, 0.7) 100%);
            }

            .card-hover:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                transition: all 0.3s ease;
            }

            html {
                scroll-behavior: smooth;
            }
        </style>
    </head>
    <body class="antialiased">
        <!-- Navigation -->
        @if(!Route::is(['customer.login', 'admin.login']))
        <nav class="fixed w-full z-50 glass border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">
                    <div class="flex items-center gap-2">
                        <a href="{{ url('/') }}">
                            <img src="{{ asset('images/logo.png') }}" alt="AutoCheck Logo" class="h-10 w-10 rounded-full object-cover border-2 border-[#F53003]/20 shadow-lg shadow-red-500/10">
                        </a>
                    </div>
                    <div class="hidden md:flex items-center gap-8 text-sm font-medium">
                        <a href="{{ route('home') }}" class="hover:text-[#F53003] transition-colors {{ request()->routeIs('home') ? 'text-[#F53003]' : '' }}">Home</a>
                        <a href="{{ route('about') }}" class="hover:text-[#F53003] transition-colors {{ request()->routeIs('about') ? 'text-[#F53003]' : '' }}">About</a>
                        <a href="{{ route('services') }}" class="hover:text-[#F53003] transition-colors {{ request()->routeIs('services') ? 'text-[#F53003]' : '' }}">Services</a>
                        <a href="{{ route('announcements') }}" class="hover:text-[#F53003] transition-colors {{ request()->routeIs('announcements') ? 'text-[#F53003]' : '' }}">Announcements</a>
                        @if (Route::has('login'))
                            <div class="flex items-center gap-4 ml-4">
                                @auth
                                    @if(auth()->user()->email === 'robert.johnson@email.com')
                                        <a href="{{ route('customer.dashboard') }}" class="px-5 py-2.5 bg-[#F53003] text-white rounded-full hover:bg-[#D42902] transition-all shadow-lg shadow-red-500/20">Dashboard</a>
                                    @elseif(in_array(auth()->user()->email, ['admin@autocheck.com', 'staff1@autocheck.com']))
                                        <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 bg-[#F53003] text-white rounded-full hover:bg-[#D42902] transition-all shadow-lg shadow-red-500/20">Dashboard</a>
                                    @else
                                        <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 bg-[#F53003] text-white rounded-full hover:bg-[#D42902] transition-all shadow-lg shadow-red-500/20">Dashboard</a>
                                    @endif
                                @else
                                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                                        <button 
                                            @click="open = !open"
                                            class="px-5 py-2.5 bg-[#1b1b18] text-white rounded-full hover:bg-black transition-all shadow-lg shadow-black/10 flex items-center gap-2"
                                        >
                                            <span>Login</span>
                                            <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </button>
                                        
                                        <div x-show="open" class="absolute h-2 w-full top-full"></div>

                                        <div 
                                            x-show="open"
                                            x-transition:enter="transition ease-out duration-200"
                                            x-transition:enter-start="opacity-0 scale-95 translate-y-[-10px]"
                                            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                            x-transition:leave="transition ease-in duration-150"
                                            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                            x-transition:leave-end="opacity-0 scale-95 translate-y-[-10px]"
                                            @click.away="open = false"
                                            class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-[60]"
                                        >
                                            <a href="{{ route('customer.login') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-[#F53003] transition-colors">Customer Login</a>
                                            <a href="{{ route('admin.login') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-[#F53003] transition-colors">Admin Login</a>
                                        </div>
                                    </div>
                                @endauth
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </nav>
        @endif

        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        @if(!Route::is(['customer.login', 'admin.login']))
        <footer class="bg-gray-50 border-t border-gray-100 pt-20 pb-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-4 gap-12 mb-16">
                    <div class="col-span-2">
                        <div class="flex items-center gap-2 mb-6">
                            <div class="w-8 h-8 bg-[#F53003] rounded-lg flex items-center justify-center text-white font-bold text-lg">A</div>
                            <span class="text-xl font-bold tracking-tight text-[#1b1b18]">AutoCheck Enterprises</span>
                        </div>
                        <p class="text-gray-500 mb-6 max-w-sm text-sm">
                            Your Trusted Automotive Service Provider Since 2017. Committed to quality, safety, and customer satisfaction.
                        </p>
                    </div>
                    <div>
                        <h4 class="font-bold text-[#1b1b18] mb-6 tracking-wide uppercase text-[10px]">Navigation</h4>
                        <ul class="space-y-4 text-sm text-gray-500">
                            <li><a href="{{ url('/') }}" class="hover:text-[#F53003] transition-colors">Home</a></li>
                            <li><a href="{{ route('about') }}" class="hover:text-[#F53003] transition-colors">About</a></li>
                            <li><a href="{{ route('services') }}" class="hover:text-[#F53003] transition-colors">Services</a></li>
                            <li><a href="{{ route('announcements') }}" class="hover:text-[#F53003] transition-colors">Announcements</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold text-[#1b1b18] mb-6 tracking-wide uppercase text-[10px]">Connect</h4>
                        <ul class="space-y-4 text-sm text-gray-500">
                            <li>Aguinaldo Highway, Dasmariñas, Cavite</li>
                            <li>contact@autocheck.com</li>
                            <li>+63 123 456 7890</li>
                        </ul>
                    </div>
                </div>
                <div class="pt-8 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-gray-400">
                    <p>© 2026 AutoCheck Enterprises. Vehicle Preventive Maintenance Tracking System.</p>
                </div>
            </div>
        </footer>
        @endif
    </body>
</html>
