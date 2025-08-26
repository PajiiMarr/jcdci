<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="border-r border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="mr-5 flex items-center space-x-2" wire:navigate>
                <x-app-logo />
            </a>

            <flux:navlist variant="outline">
                <flux:navlist.group  class="grid">
                    <flux:navlist.item icon="home-icon" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
                </flux:navlist.group>

                {{-- <flux:navlist.group class="grid">
                    <flux:navlist.item icon="sparkle" :href="route('performances')" :current="request()->routeIs('performances')" wire:navigate>{{ __('Performances') }}</flux:navlist.item>
                </flux:navlist.group>
                
                <flux:navlist.group class="grid">
                    <flux:navlist.item icon="paper" :href="route('posts')" :current="request()->routeIs('posts')" wire:navigate>{{ __('Posts') }}</flux:navlist.item>
                </flux:navlist.group> --}}

                <flux:navlist.group class="grid">
                    <flux:navlist.item icon="featured" :href="route('featured')" :current="request()->routeIs('featured')" wire:navigate>{{ __('Featured') }}</flux:navlist.item>
                </flux:navlist.group>

                {{-- <flux:navlist.group class="grid">
                    <flux:navlist.item icon="event-calendar" :href="route('community')" :current="request()->routeIs('community')" wire:navigate>{{ __('Community') }}</flux:navlist.item>
                </flux:navlist.group> --}}
                
                <flux:navlist.group class="grid">
                    <flux:navlist.item icon="event-calendar" :href="route('events')" :current="request()->routeIs('events')" wire:navigate>{{ __('Events') }}</flux:navlist.item>
                </flux:navlist.group>

                <flux:navlist.group class="grid">
                    <flux:navlist.item icon="manage" :href="route('manage')" :current="request()->routeIs('manage')" wire:navigate>{{ __('Manage Site') }}</flux:navlist.item>
                </flux:navlist.group>

                <flux:navlist.group class="grid">
                    <flux:navlist.item icon="officers" :href="route('officers')" :current="request()->routeIs('officers')" wire:navigate>{{ __('Officers') }}</flux:navlist.item>
                </flux:navlist.group>
                
                <flux:navlist.group class="grid">
                    <flux:navlist.item icon="bookings" :href="route('bookings')" :current="request()->routeIs('bookings')" wire:navigate>{{ __('Bookings') }}</flux:navlist.item>
                </flux:navlist.group>
                
                @if(auth()->check() && auth()->user()->is_superadmin)
                <flux:navlist.group class="grid">
                    <flux:navlist.item icon="admin-users" :href="route('admin-users')" :current="request()->routeIs('admin-users')" wire:navigate>{{ __('Users') }}</flux:navlist.item>
                </flux:navlist.group>
                @endif

                <flux:navlist.group class="grid">
                    <flux:navlist.item icon="logs" :href="route('logs')" :current="request()->routeIs('logs')" wire:navigate>{{ __('Logs') }}</flux:navlist.item>
                </flux:navlist.group>

            </flux:navlist>

            <flux:spacer />

            <!-- Desktop User Menu -->
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="flex w-full items-center gap-2 px-3 py-2 rounded-lg bg-zinc-200 dark:bg-zinc-700 hover:bg-zinc-300 dark:hover:bg-zinc-600">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                        {{ auth()->user()->initials() }}
                    </span>
                    <span class="hidden md:block">{{ auth()->user()->name }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 15l-7-7-7 7"/>
                    </svg>
                </button>

                <!-- Dropdown (opens upwards) -->
                <div x-show="open" @click.away="open = false"
                    class="absolute right-0 bottom-full mb-2 w-56 bg-white dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg shadow-lg z-50">
                    <div class="px-4 py-3 text-sm">
                        <p class="font-semibold">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ auth()->user()->email }}</p>
                    </div>
                    <div class="border-t border-gray-200 dark:border-zinc-700"></div>
                    <a href="/settings/profile" class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-zinc-700">{{ __('Settings') }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-zinc-700">
                            {{ __('Log Out') }}
                        </button>
                    </form>
                </div>
            </div>

        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <!-- Mobile User Menu -->
    <div x-data="{ open: false }" class="relative">
        <button @click="open = !open" class="flex items-center gap-2 p-2 rounded-lg bg-zinc-200 dark:bg-zinc-700 hover:bg-zinc-300 dark:hover:bg-zinc-600">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                {{ auth()->user()->initials() }}
            </span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <!-- Dropdown -->
        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-56 bg-white dark:bg-zinc-800 border border-gray-200 dark:border-zinc-700 rounded-lg shadow-lg z-50">
            <div class="px-4 py-3 text-sm">
                <p class="font-semibold">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">{{ auth()->user()->email }}</p>
            </div>
            <div class="border-t border-gray-200 dark:border-zinc-700"></div>
            <a href="/settings/profile" class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-zinc-700">{{ __('Settings') }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-zinc-700">
                    {{ __('Log Out') }}
                </button>
            </form>
        </div>
    </div>

        </flux:header>

        {{ $slot }}

        @vite('resources/js/app.js')
        <!-- Include FullCalendar CSS -->

        <!-- Include FullCalendar JS -->
        <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
        @fluxScripts
    </body>
</html>
