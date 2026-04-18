<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">
            
            <!-- Off-canvas menu for mobile -->
            <div x-show="sidebarOpen" class="relative z-50 lg:hidden" role="dialog" aria-modal="true" style="display: none;">
                <!-- Backdrop -->
                <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/80"></div>

                <div class="fixed inset-0 flex">
                    <!-- Sidebar panel -->
                    <div x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" @click.away="sidebarOpen = false" class="relative mr-16 flex w-full max-w-xs flex-1">
                        <div class="absolute left-full top-0 flex w-16 justify-center pt-5">
                            <button @click="sidebarOpen = false" type="button" class="-m-2.5 p-2.5 text-white">
                                <span class="sr-only">Close sidebar</span>
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Mobile Sidebar Content -->
                        <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-white px-6 pb-4">
                            <div class="flex h-16 shrink-0 items-center border-b border-gray-200">
                                <h1 class="text-2xl font-bold text-indigo-600">SIM <span class="text-gray-800">Inventaris</span></h1>
                            </div>
                            <nav class="flex flex-1 flex-col mt-2">
                                <ul role="list" class="flex flex-1 flex-col gap-y-7">
                                    <li>
                                        <ul role="list" class="-mx-2 space-y-1">
                                            @include('layouts.sidebar-links')
                                        </ul>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Static sidebar for desktop -->
            <div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-72 lg:flex-col no-print bg-white shadow-lg border-r border-gray-200 transition-all duration-300">
                <div class="flex grow flex-col gap-y-5 overflow-y-auto px-6 pb-4">
                    <!-- Sidebar Logo -->
                    <div class="flex h-16 shrink-0 items-center border-b border-gray-100 mb-2">
                         <div class="w-10 h-10 rounded-lg bg-indigo-600 flex items-center justify-center text-white font-bold mr-3">SIM</div>
                         <h1 class="text-xl font-extrabold text-gray-900 tracking-tight">Inventaris</h1>
                    </div>
                    
                    <!-- Sidebar Links -->
                    <nav class="flex flex-1 flex-col">
                        <ul role="list" class="flex flex-1 flex-col gap-y-7">
                            <li>
                                <ul role="list" class="-mx-2 space-y-2">
                                    @include('layouts.sidebar-links')
                                </ul>
                            </li>

                            <li class="mt-auto">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="group flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 text-gray-700 hover:bg-red-50 hover:text-red-700 transition-colors">
                                        <svg class="h-6 w-6 shrink-0 text-gray-400 group-hover:text-red-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                        </svg>
                                        Log Out
                                    </a>
                                </form>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>

            <!-- Main area -->
            <div class="flex flex-1 flex-col lg:pl-72 w-full lg:w-[calc(100%-18rem)]">
                <!-- Topbar header -->
                <div class="sticky top-0 z-40 flex h-20 shrink-0 items-center gap-x-4 border-b border-gray-200 bg-white/80 backdrop-blur-md px-4 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8 no-print transition-all">
                    <!-- Mobile Hamburger -->
                    <button @click="sidebarOpen = true" type="button" class="-m-2.5 p-2.5 text-gray-700 lg:hidden focus:outline-none hover:bg-gray-100 rounded-md transition duration-200">
                        <span class="sr-only">Open sidebar</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <!-- Separator -->
                    <div class="h-6 w-px bg-gray-200 lg:hidden" aria-hidden="true"></div>

                    <!-- Header Content -->
                    <div class="flex flex-1 justify-between items-center h-full">
                        <div class="font-semibold text-xl text-gray-800 leading-tight truncate">
                            @isset($header)
                                {{ $header }}
                            @endisset
                        </div>

                        <!-- Profile Dropdown -->
                        <div class="flex items-center gap-x-4 lg:gap-x-6">
                            <div class="relative" x-data="{ openProfile: false }" @click.away="openProfile = false" @close.stop="openProfile = false">
                                <button @click="openProfile = !openProfile" type="button" class="flex items-center gap-x-3 p-1.5 focus:outline-none rounded-full hover:bg-gray-50 transition-colors" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                                    <span class="sr-only">Open user menu</span>
                                    <div class="h-9 w-9 rounded-full bg-indigo-600 flex items-center justify-center font-bold text-white shadow-sm ring-2 ring-white">
                                        {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                                    </div>
                                    <span class="hidden lg:flex lg:items-center">
                                        <span class="ml-2 text-sm font-semibold leading-6 text-gray-900" aria-hidden="true">{{ Auth::user()->name ?? 'User' }}</span>
                                        <svg class="ml-2 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                        </svg>
                                    </span>
                                </button>
                                
                                <!-- Profile Dropdown menu -->
                                <div x-show="openProfile" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 z-10 mt-2.5 w-48 origin-top-right rounded-md bg-white py-2 shadow-lg ring-1 ring-gray-900/5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1" style="display: none;">
                                    <div class="px-4 py-2 border-b border-gray-100 mb-1">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ Auth::user()->name ?? 'User' }}</p>
                                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email ?? '-' }}</p>
                                    </div>
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm leading-6 text-gray-700 hover:bg-gray-50 hover:text-indigo-600 transition" role="menuitem">Your Profile</a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm leading-6 text-gray-700 hover:bg-red-50 hover:text-red-700 transition" role="menuitem">Sign Out</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content Slot -->
                <main class="flex-1 overflow-y-auto">
                    <!-- Page Content Wrapper -->
                    <div>
                        <!-- Optional Error Layout Message (can be used universally) -->
                        @if (session('error'))
                            <div class="bg-red-600">
                                <div class="max-w-7xl mx-auto py-3 px-3 sm:px-6 lg:px-8">
                                    <div class="flex items-center justify-between flex-wrap">
                                        <div class="w-0 flex-1 flex items-center">
                                            <span class="flex p-2 rounded-lg bg-red-800">
                                                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                            </span>
                                            <p class="ml-3 font-medium text-white truncate"><span>{{ session('error') }}</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
