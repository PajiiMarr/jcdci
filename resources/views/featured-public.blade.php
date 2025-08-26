<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Featured - JCDCI</title>
    
    <!-- Stylesheets -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <link rel="icon" type="image/svg+xml" href="{{ $general_contents && $general_contents->logo_path ? asset('storage/uploads/' . basename($general_contents->logo_path)) : asset('images/LogoColored.png') }}">
    @vite(['resources/css/client.css', 'resources/css/aos.css'])
    
</head>

<body class="bg-black">
    <!-- ==================== -->
    <!-- NAVIGATION SECTION -->
    <!-- ==================== -->
<nav 
    x-data="{ 
        scrolled: false,
        lastScroll: 0,
        isVisible: true,
        init() {
            window.addEventListener('scroll', () => {
                const currentScroll = window.scrollY;
                this.scrolled = currentScroll > window.innerHeight - 400;
                
                // Show nav when scrolling up or at the top
                if (currentScroll < this.lastScroll || currentScroll < 100) {
                    this.isVisible = true;
                } else {
                    this.isVisible = false;
                }
                
                this.lastScroll = currentScroll;
            });
        }
    }" 
    :class="{
        'opacity-0 -translate-y-full': !isVisible,
        'opacity-100 translate-y-0': isVisible
    }"
    class="fixed top-0 left-0 w-full z-50 transition-all duration-500 ease-[cubic-bezier(0.4,0,0.2,1)]"
>
    <!-- Enhanced blur + gradient overlay -->
    {{-- <div class="absolute inset-0 pointer-events-none">
        <!-- Smoother blur backdrop with transition -->
        <div 
            class="absolute inset-0 bg-red-500/10 transition-all duration-300"
            :class="{
                'backdrop-blur-sm': !scrolled,
                'backdrop-blur-md': scrolled
            }"
        ></div>
        
        <!-- Refined gradient overlay -->
        <div class="absolute inset-0 bg-gradient-to-b from-red-200/20 via-red-100/5 to-transparent"></div>
    </div> --}}

    <div class="hidden md:flex relative container mx-auto flex justify-between items-center py-4 px-4">
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-3">
                <a href="/" class="group">
                    <img src="{{ $general_contents && $general_contents->logo_path ? asset('storage/uploads/' . basename($general_contents->logo_path)) : asset('images/LogoColored.png') }}"  
                        alt="Jambangan Logo" 
                        class="h-12 w-auto transition-transform duration-300 group-hover:scale-105">
                </a>
            </div>
            <ul class="flex space-x-4 font-thin">
                <li><a href="{{ route('about-public') }}" class="relative text-base text-white hover:text-yellow-400 transition duration-300 group">
                    ABOUT US<span class="absolute left-0 bottom-0 w-0 h-0.5 bg-yellow-400 transition-all duration-300 group-hover:w-full"></span>
                </a></li>
                <li><a href="{{ route('featured-public') }}" class="relative text-base text-white hover:text-red-500 transition duration-300 group">
                    FEATURED<span class="absolute left-0 bottom-0 w-0 h-0.5 bg-red-500 transition-all duration-300 group-hover:w-full"></span>
                </a></li>
                <li><a href="{{ route('performances-public') }}" class="relative text-base text-white hover:text-red-500 transition duration-300 group">
                    PERFORMANCES<span class="absolute left-0 bottom-0 w-0 h-0.5 bg-red-500 transition-all duration-300 group-hover:w-full"></span>
                </a></li>
            </ul>
        </div>
        <x-search-booking-icons />
    </div>

<div class="flex md:hidden px-4 py-2">
    <flux:sidebar.toggle icon="bars-3" />
</div>

<flux:sidebar 
    stashable 
    sticky 
    class="lg:hidden bg-black dark:border-zinc-700 dark:bg-zinc-900/90">

    <!-- Sidebar Close Button -->
    <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

    <!-- Transferred Nav -->
    <div class="flex flex-col space-y-6 py-4 px-4">
        <!-- Logo -->
        <div class="flex items-center gap-3">
            <a href="/" class="group">
                <img src="{{ $general_contents && $general_contents->logo_path ? asset('storage/uploads/' . basename($general_contents->logo_path)) : asset('images/LogoColored.png') }}"  
                    alt="Jambangan Logo" 
                    class="h-12 w-auto transition-transform duration-300 group-hover:scale-105">
            </a>
        </div>

        <!-- Nav Links -->
        <ul class="flex flex-col space-y-4 font-thin">
            <li>
                <a href="{{ route('about-public') }}" class="relative text-base text-white dark:text-white hover:text-yellow-400 transition duration-300 group">
                    ABOUT US
                    <span class="absolute left-0 bottom-0 w-0 h-0.5 bg-yellow-400 transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>
            <li>
                <a href="{{ route('featured-public') }}" class="relative text-base text-white dark:text-white hover:text-red-500 transition duration-300 group">
                    FEATURED
                    <span class="absolute left-0 bottom-0 w-0 h-0.5 bg-red-500 transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>
            <li>
                <a href="{{ route('performances-public') }}" class="relative text-base text-white dark:text-white hover:text-red-500 transition duration-300 group">
                    PERFORMANCES
                    <span class="absolute left-0 bottom-0 w-0 h-0.5 bg-red-500 transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>
        </ul>

        <!-- Search / Booking Icons -->
        <!-- Booking Text with Animations -->
<div class="flex items-center space-x-4">
    <a href="{{ route('bookings-public') }}" class="group relative">
        <span class="inline-block text-lg font-medium text-white transition-all duration-300 transform group-hover:scale-110 group-hover:-rotate-7">
            BOOK US NOW!
        </span>
        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-yellow-400 to-red-500 transition-all duration-300 group-hover:w-full"></span>
    </a>
</div>
    </div>

    <flux:spacer />
</flux:sidebar>



</nav>

    <!-- ==================== -->
    <!-- HERO SECTION -->
    <!-- ==================== -->
    <section class="relative h-[60vh] flex items-center justify-center overflow-hidden"
        data-aos="fade-zoom-in"
        data-aos-easing="ease-in-back"
        data-aos-duration="1000">
        <div class="absolute inset-0 bg-gradient-to-b from-black/40 to-transparent z-10"></div>
        <div class="absolute inset-0 bg-[asset('images/best2.png')] bg-cover bg-center transform scale-110"></div>
        <div class="relative z-20 text-center px-4">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-white mb-4">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 via-red-500 to-yellow-400 animate-text-gradient">
                    Featured
                </span>
            </h1>
            <p class="text-xl sm:text-2xl text-gray-200">Celebrating Excellence and Achievement</p>
        </div>
    </section>

    <!-- ==================== -->
    <!-- FEATURED CONTENT SECTION -->
    <!-- ==================== -->
    <section id="featured" class="py-12 sm:py-24 bg-black relative overflow-hidden"
        data-aos="fade-up"
        data-aos-duration="1000">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Leadership Section -->
            @if(!empty($leadership) && count($leadership) > 0)
                <div class="mb-16">
                    <h2 class="text-3xl font-bold text-white mb-8 pb-2 border-b-2 border-yellow-400 inline-block">
                        Leadership
                    </h2>
                    <div class="grid grid-cols-1 gap-8">
                        @foreach($leaderships as $leader)
                            <div class="border-t border-zinc-200 dark:border-zinc-800 py-6 space-y-6">
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                                    @if($leader['media'])
                                        <div class="order-2 lg:order-1">
                                            @if($leader['media']['is_image'])
                                                <div class="overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-lg">
                                                    <img src="{{ $leader['media']['url'] }}" 
                                                        alt="Leadership Image" 
                                                        class="w-full h-64 lg:h-80 object-cover transition-transform duration-300 hover:scale-105">
                                                </div>
                                            @elseif($leader['media']['is_video'])
                                                <div class="overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-lg">
                                                    <video class="w-full h-64 lg:h-80 object-cover" controls>
                                                        <source src="{{ $leader['media']['url'] }}" type="{{ $leader['media']['type'] }}">
                                                    </video>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                    <div class="order-1 lg:order-2 space-y-4">
                                        <h3 class="text-2xl font-bold text-white">{{ $leader['data']['name'] }}</h3>
                                        <p class="text-lg text-yellow-400 font-semibold">{{ $leader['data']['position'] }}</p>
                                        <p class="text-gray-300 leading-relaxed">{{ $leader['data']['description'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Awards Section -->
            @if(!empty($awards) && count($awards) > 0)
                <div class="mb-16">
                    <h2 class="text-3xl font-bold text-white mb-8 pb-2 border-b-2 border-red-500 inline-block">
                        Awards & Recognition
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($awards as $award)
                            <div class="bg-gradient-to-r from-zinc-800/50 to-zinc-900/50 p-6 rounded-xl border border-zinc-700 hover:border-yellow-400 transition-all duration-300 transform hover:scale-105 shadow-lg">
                                <div class="flex items-start space-x-4">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 bg-gradient-to-r from-yellow-400 to-red-500 rounded-full flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-xl font-bold text-white mb-2">{{ $award['data']['award'] }}</h3>
                                        <p class="text-yellow-400 font-semibold mb-1">{{ $award['data']['year'] }}</p>
                                        <p class="text-gray-300 mb-1">{{ $award['data']['event'] }}</p>
                                        <p class="text-gray-400 text-sm">{{ $award['data']['venue'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Certificates Section -->
            {{-- <div class="mb-16">
                <h2 class="text-3xl font-bold text-white mb-8 pb-2 border-b-2 border-yellow-400 inline-block">
                    Certificates
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($certificates as $cert)
                        @if($cert['media'])
                            <div class="group relative">
                                <div class="overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700 shadow-lg">
                                    @if($cert['media']['is_image'])
                                        <img src="{{ $cert['media']['url'] }}" 
                                            alt="Certificate Image" 
                                            class="w-full h-64 object-contain bg-white transition-transform duration-300 group-hover:scale-105">
                                    @elseif($cert['media']['is_video'])
                                        <video class="w-full h-64 object-cover" controls>
                                            <source src="{{ $cert['media']['url'] }}" type="{{ $cert['media']['type'] }}">
                                        </video>
                                    @endif
                                </div>
                                <div class="mt-3 text-center">
                                    <p class="text-white font-medium">{{ $cert['data']['title'] }}</p>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div> --}}

            <!-- Research Section -->
            @if(!empty($researches) && count($researches) > 0)
                <div class="mb-16">
                    <h2 class="text-3xl font-bold text-white mb-8 pb-2 border-b-2 border-red-500 inline-block">
                        Research & Documentation
                    </h2>
                    <div class="grid grid-cols-1 gap-8">
                        @foreach($researches as $research)
                            <div class="border-t border-zinc-200 dark:border-zinc-800 py-6 space-y-6">
                                <div class="space-y-4">
                                    <h3 class="text-2xl font-bold text-white">{{ $research['data']['title'] }}</h3>
                                    <div class="flex flex-wrap gap-4 text-sm">
                                        <span class="text-yellow-400 font-semibold">Researched and Presented by: {{ $research['data']['presenter'] }}</span>
                                        <span class="text-gray-400">{{ $research['data']['date'] }}</span>
                                    </div>
                                    <p class="text-gray-300 leading-relaxed">{{ $research['data']['description'] }}</p>
                                </div>
                                
                                @if(count($research['media']) > 0)
                                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                                        @foreach($research['media'] as $media)
                                            <div class="overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700">
                                                @if($media['is_image'])
                                                    <img src="{{ $media['url'] }}" 
                                                        alt="Research Image" 
                                                        class="w-full h-48 object-cover transition-transform duration-200 hover:scale-105">
                                                @elseif($media['is_video'])
                                                    <video class="w-full h-48 object-cover" controls>
                                                        <source src="{{ $media['url'] }}" type="{{ $media['type'] }}">
                                                    </video>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            <!-- Gallery Section -->
            @if(!empty($galleries) && count($galleries) > 0)
                <div class="mb-16">
                    <h2 class="text-3xl font-bold text-white mb-8 pb-2 border-b-2 border-yellow-400 inline-block">
                        Gallery Highlights
                    </h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                        @foreach($galleries as $gallery)
                            @foreach($gallery['media'] as $media)
                                <div class="group relative overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700">
                                    @if($media['is_image'])
                                        <img src="{{ $media['url'] }}" 
                                            alt="Gallery Image" 
                                            class="w-full h-48 object-cover transition-transform duration-300 group-hover:scale-110">
                                    @elseif($media['is_video'])
                                        <video class="w-full h-48 object-cover" controls>
                                            <source src="{{ $media['url'] }}" type="{{ $media['type'] }}">
                                        </video>
                                    @endif
                                    <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- ==================== -->
    <!-- CONTACT SECTION -->
    <!-- ==================== -->
    <section id="contact" 
        class="py-12 sm:py-20 bg-[#121212] text-white shadow-inner relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Red gradient glow at top and bottom for style -->
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-yellow-400 via-red-600 to-yellow-400 opacity-25 animate-pulse"></div>
            <div class="absolute bottom-0 left-0 w-full h-2 bg-gradient-to-r from-yellow-400 via-red-600 to-yellow-400 opacity-25 animate-pulse"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- First Column: Text Content (Left Aligned) -->
                    <div class="flex flex-col justify-center space-y-4 text-left">
                        <x-contact-info title="BOOK US" :general_contents="$general_contents" />
                    </div>
                    
                    <!-- Second Column: Button -->
                    <div class="flex justify-center items-center">
                        <a href="{{ route('bookings-public') }}"
                           class="inline-block bg-gradient-to-r from-red-500 to-yellow-400 hover:opacity-90 text-white font-semibold py-4 sm:py-6 px-10 sm:px-12 rounded-lg shadow-lg transition-all duration-300 ease-in-out transform hover:scale-105 text-xl sm:text-2xl">
                            Go to Bookings →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== -->
    <!-- FOOTER SECTION -->
    <!-- ==================== -->
    <footer class="p-4 sm:p-6 shadow-inner text-white bg-[#121212] text-sm sm:text-base">
        <div class="container mx-auto flex justify-between items-center">
            <div class="text-left">
            </div>
            
            <!-- Social Links -->
            <div class="flex items-center">
                <h3 class="text-lg sm:text-xl font-semibold mr-4 text-yellow-400">Follow Us</h3>
                <div class="flex space-x-4">
                    @forelse($social_medias_list as $social)
                        <a href="{{ $social->link }}" target="_blank" class="group" aria-label="{{ $social->platform }}">
                            @switch(strtolower($social->platform))
                                @case('facebook')
                                    <svg class="w-8 h-8 text-white hover:text-[#1877F2] transition-colors duration-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>
                                    </svg>
                                    @break
                                
                                @case('instagram')
                                    <svg class="w-8 h-8 text-white hover:text-[#E4405F] transition-colors duration-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.281-.059 1.689-.073 4.849-.073zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                    </svg>
                                    @break
                                
                                @case('youtube')
                                    <svg class="w-8 h-8 text-white hover:text-[#FF0000] transition-colors duration-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                    </svg>
                                    @break
                                
                                @case('tiktok')
                                    <svg class="w-8 h-8 text-white hover:text-[#000000] transition-colors duration-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12.53.02C13.84 0 15.14.01 16.44 0c.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                                    </svg>
                                    @break
                                
                                @case('twitter')
                                @case('x')
                                    <svg class="w-8 h-8 text-white hover:text-[#000000] transition-colors duration-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                    </svg>
                                    @break
                                
                                @case('linkedin')
                                    <svg class="w-8 h-8 text-white hover:text-[#0A66C2] transition-colors duration-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                    </svg>
                                    @break
                                
                                @default
                                    <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-white">
                                        {{ strtoupper(substr($social->platform, 0, 1)) }}
                                    </div>
                            @endswitch
                        </a>
                    @empty
                        <p class="text-gray-400 text-sm">No social media links available</p>
                    @endforelse
                </div>
            </div>
        </div>
    </footer>

    <!-- ==================== -->
    <!-- SCRIPTS -->
    <!-- ==================== -->
    @vite(['resources/js/aos.js', 'resources/js/carousel.js', 'resources/js/alpine.js'])

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js" defer></script>
</body>
</html>