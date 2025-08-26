<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JCDCI</title>
    
    <!-- Stylesheets -->
    @vite(['resources/css/client.css', 'resources/css/aos.css'])
    <link rel="icon" type="image/svg+xml" href="{{ $general_contents && $general_contents->logo_path ? asset('storage/uploads/' . basename($general_contents->logo_path)) : asset('images/LogoColored.png') }}">
    {{-- @vite('resources/css/app.css') --}}

    {{-- <link rel="stylesheet" href="{{ asset('build/app.css') }}"> --}}

    {{-- <link rel="icon" type="image/svg+xml" href="{{ asset('image¡s/logo.png') }}"> --}}
    {{-- <link href="https://fonts.google.com/specimen/DM+Serif+Text?categoryFilters=Feeling:%2FExpressive%2FBusiness" rel="stylesheet"> --}}
    {{-- <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    
    <!-- Scripts (deferred) -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js" defer></script> --}}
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
    <section data-aos="fade-zoom-in" data-aos-easing="ease-in-back" data-aos-duration="1000" class="relative">
        <div class="relative w-full h-screen flex text-white overflow-hidden">
            <!-- Background Slides -->
            @foreach($cover_medias as $index => $item)
                <div class="bg-gradient-to-b absolute inset-0 w-full h-full bg-cover bg-center transition-opacity duration-300 ease-in-out opacity-0"
                    style="background-image: url('{{ !empty($item['file_data']) ? asset('storage/uploads/' . basename($item['file_data'])) : asset('images/placeholder.png') }}'); {{ $index != 0 ? 'display: none;' : '' }}">
                </div>
            @endforeach

            <!-- Gradient Overlays -->
            <div class="absolute inset-0 pointer-events-none z-0" 
                 style="background: linear-gradient(to bottom, rgba(0,0,0,0) 80%, rgba(0,0,0,0.7) 97%, rgba(0,0,0,1) 100%);">
            </div>
            
            <div class="absolute inset-0 z-0 opacity-20 mix-blend-overlay animate-gradient-shift" 
                 style="background: linear-gradient(45deg, rgba(234, 179, 8, 0.3) 0%, rgba(239, 68, 68, 0.3) 50%, rgba(234, 179, 8, 0.3) 100%); background-size: 200% 200%;">
            </div>

            <div class="absolute inset-0 bg-[#121212]" 
                 @if($cover_medias->isEmpty()) style="display: block;" @else style="display: none;" @endif>
            </div>

            <!-- Hero Content -->
                        <!-- Hero Content -->
            <div class="shadow-text absolute bottom-10 transform z-10 drop-shadow-2xl px-4 sm:px-6">
                <h1 class="flex gap-3 text-2xl sm:text-3xl md:text-4xl drop-shadow-2xl font-extrabold">
                    <span class="flex items-center gap-3 text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 via-red-500 to-yellow-400 animate-text-gradient">
                        <img src="{{ $general_contents && $general_contents->logo_path ? asset('storage/uploads/' . basename($general_contents->logo_path)) : asset('images/LogoColored.png') }}"
                            alt="Jambangan Logo"
                            class="h-20 w-auto transition-transform duration-300 group-hover:scale-105">
                        {{ $general_contents->official_name ?? "Jambangan Cultural Dance Company Inc." }}
                    </span>
                </h1>
                <p class="text-lg sm:text-xl mt-4 drop-shadow-2xl" id="slide-caption"></p>
            </div>



            <!-- Progress Bar -->
            {{-- <div class="absolute bottom-0 left-0 w-full h-1 bg-black/30 z-20">
                <div id="progress-bar" class="h-full bg-gradient-to-r from-yellow-400 via-red-500 to-yellow-400" style="width: 0%"></div>
            </div> --}}

            {{-- <!-- Carousel Controls -->
            <button onclick="prevSlide()" 
                    class="absolute left-2 sm:left-4 z-10 bg-black/30 hover:bg-yellow-400/20 text-white hover:text-yellow-400 px-2 sm:px-4 py-2 rounded-full text-xl sm:text-2xl transition-all duration-300 border border-transparent hover:border-yellow-400">
                &lt;
            </button>
            <button onclick="nextSlide()" 
                    class="absolute right-2 sm:right-4 z-10 bg-black/30 hover:bg-red-500/20 text-white hover:text-red-500 px-2 sm:px-4 py-2 rounded-full text-xl sm:text-2xl transition-all duration-300 border border-transparent hover:border-red-500">
                &gt;
            </button> --}}
        </div>
    </section>

    <!-- ==================== -->
    <!-- MAIN CONTENT SECTIONS -->
    <!-- ==================== -->
    <main class="space-y-24">


        <!-- Events Section -->
        <!-- Events Section -->
    <section id="upcoming-events" class="py-8 sm:py-12 bg-black shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xl sm:text-2xl text-white font-extrabold mb-4 sm:mb-6 relative pl-6 ml-4 sm:ml-10 before:content-['|'] before:absolute before:left-0 before:text-[#EAB308] before:text-2xl sm:before:text-3xl">
                PERFORMANCES
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($events as $eventData)
            <div class="bg-zinc-900 rounded-lg overflow-hidden shadow-lg flex flex-col h-full">
                <!-- Flexible Content Area -->
                <div class="flex-grow flex flex-col">
                    <!-- Event Header -->
                    <div class="p-4 border-b border-zinc-700">
                        <h3 class="text-lg font-bold text-white">{{ $eventData['event']->event_name }}</h3>
                        <p class="text-sm text-yellow-400 mt-1">{{ $eventData['type_label'] }}</p>
                        <p class="text-sm text-gray-300 mt-2">{{ $eventData['event']->location }}</p>
                        <p class="text-xs text-gray-400 mt-1">
                            {{ \Carbon\Carbon::parse($eventData['event']->start_date)->format('M d, Y') }}
                            @if($eventData['event']->end_date && $eventData['event']->end_date != $eventData['event']->start_date)
                                - {{ \Carbon\Carbon::parse($eventData['event']->end_date)->format('M d, Y') }}
                            @endif
                        </p>
                    </div>

                    <!-- Media Gallery -->
                    @if($eventData['all_media']->isNotEmpty())
                        <div class="relative">
                            <div class="h-64 relative overflow-hidden">
                                @if($eventData['all_media']->count() == 1)
                                    @php $media = $eventData['all_media']->first(); @endphp
                                    @if($media['is_image'])
                                        <img src="{{ $media['url'] }}" 
                                            alt="{{ $eventData['event']->event_name }}"
                                            class="w-full h-full object-cover">
                                    @elseif($media['is_video'])
                                        <video src="{{ $media['url'] }}" 
                                            class="w-full h-full object-cover"
                                            controls>
                                        </video>
                                    @endif
                                @else
                                    <div class="grid grid-cols-2 h-full gap-1">
                                        @foreach($eventData['all_media']->take(4) as $index => $media)
                                            <div class="relative col-span-1 overflow-hidden">
                                                @if($media['is_image'])
                                                    <img src="{{ $media['url'] }}" 
                                                        alt="{{ $eventData['event']->event_name }}"
                                                        class="w-full h-full object-cover">
                                                @elseif($media['is_video'])
                                                    <video src="{{ $media['url'] }}" 
                                                        class="w-full h-full object-cover"></video>
                                                    <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-30">
                                                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M8 5v14l11-7z"/>
                                                        </svg>
                                                    </div>
                                                @endif

                                                @if($index == 3 && $eventData['all_media']->count() > 4)
                                                    <div class="absolute inset-0 bg-black bg-opacity-70 flex items-center justify-center">
                                                        <span class="text-white text-lg font-bold">
                                                            +{{ $eventData['all_media']->count() - 4 }} more
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            @if($eventData['all_media']->count() > 1)
                                <div class="absolute top-2 right-2 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded">
                                    {{ $eventData['all_media']->count() }} 
                                    {{ $eventData['all_media']->count() == 1 ? 'item' : 'items' }}
                                </div>
                            @endif
                        </div>
                    @else
                        <!-- No media placeholder -->
                        <div class="h-64 bg-gradient-to-br from-yellow-500 to-red-500 flex items-center justify-center">
                            <span class="text-white text-xl font-bold">Jambangan</span>
                        </div>
                    @endif

                    <!-- Event Description -->
                    @if($eventData['event']->description)
                        <div class="p-4 border-t border-zinc-700">
                            <p class="text-sm text-gray-300 line-clamp-3">
                                {{ Str::limit($eventData['event']->description, 120) }}
                            </p>
                        </div>
                    @endif
                </div>

                <!-- See More Button -->
                <div class="p-4 border-t border-zinc-700">
                    <a href="{{ route('performances-public') }}#{{ $eventData['type'] }}" 
                    class="inline-block w-full text-center bg-gradient-to-r from-yellow-400 to-red-500 hover:from-yellow-500 hover:to-red-600 text-white font-semibold py-2 px-4 rounded-lg transition-all duration-300 ease-in-out transform hover:scale-105 shadow-lg">
                        See More →
                    </a>
                </div>
            </div>
        @endforeach
    </div>


            <!-- View All Performances Button -->
            <div class="text-center mt-8">
                <a href="{{ route('performances-public') }}" 
                class="inline-block bg-transparent border-2 border-yellow-400 text-yellow-400 hover:bg-yellow-400 hover:text-black font-semibold py-3 px-8 rounded-lg transition-all duration-300 ease-in-out transform hover:scale-105">
                    View All Performances
                </a>
            </div>
        </div>
    </section>

<style>
    /* Line clamp utility for description */
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

        <section id="contact" 
            class="py-12 sm:py-20 bg-[#121212] text-white shadow-inner relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Red gradient glow at top and bottom for style -->
                <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-yellow-400 via-red-600 to-yellow-400 opacity-25 animate-pulse"></div>
                <div class="absolute bottom-0 left-0 w-full h-2 bg-gradient-to-r from-yellow-400 via-red-600 to-yellow-400 opacity-25 animate-pulse"></div>

                <x-contact-info title="BOOK US" :general_contents="$general_contents" />
                
                <div class="mt-8 text-center">
                    <a href="{{ route('bookings-public') }}"
                       class="inline-block bg-red-600 hover:bg-yellow-400 text-white hover:text-black font-semibold py-2 sm:py-3 px-6 sm:px-8 rounded-full shadow-lg transition-all duration-300 ease-in-out transform hover:scale-105 ring-2 ring-yellow-400 text-sm sm:text-base">
                        Go to Bookings →
                    </a>
                </div>
            </div>
        </section>
    </main>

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
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    @vite(['resources/js/aos.js', 'resources/js/alpine.js'])
    
    <script>
        // Carousel functionality
        let currentSlide = 0;
        const slides = @json($cover_medias);
        const captions = slides.map(slide => `${slide.title ?? ''}  ${slide.subtitle ?? ''}`);
        const slideElements = document.querySelectorAll('.bg-cover');
        const progressBar = document.getElementById('progress-bar');
        let progressInterval;
        let progress = 0;
        const SLIDE_DURATION = 12000; // 12 seconds in milliseconds
        const PROGRESS_STEPS = 200;
        const PROGRESS_INTERVAL = SLIDE_DURATION / PROGRESS_STEPS; // 60ms per step
    
        function updateSlide() {
            // First fade out current slide
            slideElements[currentSlide].style.opacity = '0';
            
            // After fade out, update display and fade in new slide
            setTimeout(() => {
                slideElements.forEach((slide, index) => {
                    slide.style.display = index === currentSlide ? 'block' : 'none';
                });
                document.getElementById('slide-caption').textContent = captions[currentSlide];
                slideElements[currentSlide].style.opacity = '1';
            }, 300); // Match the CSS transition duration
        }
    
        function resetProgress() {
            progress = 0;
            progressBar.style.transition = 'none';
            progressBar.style.width = '0%';
            // Force a reflow
            progressBar.offsetHeight;
            progressBar.style.transition = 'width 100ms linear';
            clearInterval(progressInterval);
            startProgress();
        }
    
        function startProgress() {
            progressInterval = setInterval(() => {
                progress += 0.5; // Adjusted for 200 steps
                progressBar.style.width = `${progress}%`;
                if (progress >= 100) {
                    clearInterval(progressInterval);
                    nextSlide();
                }
            }, PROGRESS_INTERVAL);
        }
    
        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            updateSlide();
            // Wait for the slide transition to complete before resetting progress
            setTimeout(resetProgress, 50);
        }
    
        function prevSlide() {
            currentSlide = (currentSlide - 1 + slides.length) % slides.length;
            updateSlide();
            // Wait for the slide transition to complete before resetting progress
            setTimeout(resetProgress, 50);
        }
    
        // Initialize
        updateSlide();
        startProgress();
        
        // New AOS initialization
        AOS.init({
            once: false,
            duration: 800,
            easing: 'ease-in-out',
            offset: 100,
            delay: 100,
        });

        // Performance Carousel Navigation
        function scrollPerformances(direction) {
            const container = document.querySelector('.flex.overflow-x-auto');
            const scrollAmount = 400; // Adjust this value to control scroll distance
            
            if (direction === 'left') {
                container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            } else {
                container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            }
        }
    </script>

    <style>
        @keyframes gradient-shift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        @keyframes text-gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .animate-gradient-shift {
            animation: gradient-shift 8s ease infinite;
        }
        .animate-text-gradient {
            background-size: 200% 200%;
            animation: text-gradient 4s ease infinite;
        }
        .animate-bounce {
            animation: bounce 2s infinite;
        }
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0) translateX(-50%); }
            40% { transform: translateY(-20px) translateX(-50%); }
            60% { transform: translateY(-10px) translateX(-50%); }
        }

        /* Smooth scroll behavior */
        html {
            scroll-behavior: smooth;
        }

        /* Optional: Add animation for section backgrounds */
        section {
            transition: background-color 0.3s ease-in-out;
        }

        /* Improve animation performance */
        section {
            will-change: transform, opacity;
            backface-visibility: hidden;
        }
    </style>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('search', () => ({
                searchOpen: false,
                searchQuery: '',
                searchResults: [],
                
                performSearch() {
                    // This is a placeholder for actual search functionality
                    // You would typically make an API call here
                    this.searchResults = [
                        {
                            id: 1,
                            type: 'Performance',
                            title: 'Sample Performance',
                            description: 'A beautiful cultural dance performance',
                            url: '#performances'
                        },
                        {
                            id: 2,
                            type: 'Event',
                            title: 'Upcoming Event',
                            description: 'Join us for an amazing cultural showcase',
                            url: '#upcoming-events'
                        },
                        {
                            id: 3,
                            type: 'Post',
                            title: 'Latest News',
                            description: 'Read about our latest achievements',
                            url: '#posts'
                        }
                    ];
                }
            }));
        });
    </script>
    @fluxScripts
    
</body>
</html>