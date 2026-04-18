<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ config('app.name', 'SIM Inventaris') }}</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script id="tailwind-config">
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                "colors": {
                    "secondary": "#006a62",
                    "inverse-on-surface": "#eff1f2",
                    "inverse-primary": "#94d3c1",
                    "tertiary-container": "#5c3e00",
                    "on-secondary": "#ffffff",
                    "on-tertiary-fixed": "#281900",
                    "on-secondary-fixed-variant": "#005049",
                    "surface-container-high": "#e6e8e9",
                    "on-error-container": "#93000a",
                    "primary-fixed-dim": "#94d3c1",
                    "on-surface-variant": "#3f4945",
                    "tertiary-fixed": "#ffdeac",
                    "surface-container-low": "#f2f4f5",
                    "tertiary-fixed-dim": "#ffba38",
                    "secondary-fixed-dim": "#66d9cc",
                    "on-primary-fixed": "#00201a",
                    "tertiary": "#3f2900",
                    "secondary-fixed": "#84f5e8",
                    "surface-bright": "#f8fafb",
                    "surface-container-lowest": "#ffffff",
                    "surface": "#f8fafb",
                    "on-secondary-container": "#006f66",
                    "on-secondary-fixed": "#00201d",
                    "primary-fixed": "#afefdd",
                    "on-background": "#191c1d",
                    "error": "#ba1a1a",
                    "on-primary-container": "#7ebdac",
                    "on-tertiary-container": "#eaa400",
                    "surface-container": "#eceeef",
                    "on-tertiary": "#ffffff",
                    "background": "#f8fafb",
                    "on-surface": "#191c1d",
                    "on-error": "#ffffff",
                    "on-primary": "#ffffff",
                    "surface-dim": "#d8dadb",
                    "on-primary-fixed-variant": "#065043",
                    "surface-container-highest": "#e1e3e4",
                    "secondary-container": "#81f3e5",
                    "outline-variant": "#bfc9c4",
                    "outline": "#707975",
                    "inverse-surface": "#2e3132",
                    "surface-variant": "#e1e3e4",
                    "primary": "#00342b",
                    "primary-container": "#004d40",
                    "error-container": "#ffdad6",
                    "on-tertiary-fixed-variant": "#604100",
                    "surface-tint": "#29695b"
                },
                "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
                },
                "fontFamily": {
                    "headline": ["Manrope", "sans-serif"],
                    "body": ["Inter", "sans-serif"],
                    "label": ["Inter", "sans-serif"]
                }
            },
        },
    }
</script>
<style>
body {
    background-color: theme("colors.surface");
    color: theme("colors.on-background")
}
.material-symbols-outlined {
    font-variation-settings: "FILL" 0, "wght" 300, "GRAD" 0, "opsz" 24
}
.ghost-border {
    border: 1px solid rgba(191, 201, 196, 0.15);
}
.ambient-shadow {
    box-shadow: 0 8px 32px -4px rgba(25, 28, 29, 0.04)
}
.bg-scenic {
    background-image: linear-gradient(to right, rgba(248, 250, 251, 1) 0%, rgba(248, 250, 251, 0.8) 50%, rgba(248, 250, 251, 0.2) 100%), url(https://lh3.googleusercontent.com/aida-public/AB6AXuBh073ytI5HR177wVy9pRtwRE74vd7V0Oi8qKib_C4IGDvfAyCRbG0-YZIzG2U69XPMEljEVS4jouWef71_uYJz6NNmD35SlYQzL_0fVaeHz8kffApROx3XzKAF3XVabebyKd4N2X82T3Ue1OmkVLvJIa5yTgBP_XH_gBngR26DVB6Wre6kB6hGnvJJTTAaN8-IAWo8D3Tdd0M_EXzzu6qYx1e8X7ZeHuY7Vw3kXIYCVFNMPiMkHiJSZYw8JmbnCUINh9fLoVqAVTjn);
    background-size: cover;
    background-position: center right
}
</style>
</head>
<body class="font-body text-on-surface antialiased flex h-screen overflow-hidden bg-surface" x-data="{ sidebarOpen: false }">

<!-- Mobile Sidebar Overlay -->
<div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 bg-black/50 z-40 md:hidden" @click="sidebarOpen = false" style="display: none;"></div>

<!-- Sidebar -->
<nav :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="transform md:translate-x-0 transition-transform duration-300 h-screen w-72 flex flex-col fixed left-0 top-0 bg-surface-container-low border-r border-slate-200/15 z-50 p-6 space-y-8 overflow-y-auto">
    <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-primary-container flex items-center justify-center text-on-primary-container shadow-sm">
                <span class="material-symbols-outlined text-2xl">medical_services</span>
            </div>
            <div>
                <h1 class="font-headline text-xl font-bold text-primary tracking-tighter">Curator Admin</h1>
                <p class="font-label text-xs text-on-surface-variant mt-0.5">Central Inventory</p>
            </div>
        </div>
        <button @click="sidebarOpen = false" class="md:hidden text-on-surface-variant flex items-center">
             <span class="material-symbols-outlined text-2xl">close</span>
        </button>
    </div>

    <!-- Move sidebar nav from dashboard.blade.php here -->
    <div class="flex-1 flex flex-col space-y-2 pt-4">
        <a class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'text-primary font-bold bg-surface-container-lowest shadow-sm' : 'text-slate-600 hover:bg-slate-200/50 hover:text-primary transition-all font-medium' }} font-body text-sm" href="{{ route('dashboard') }}">
            <span class="material-symbols-outlined" {{ request()->routeIs('dashboard') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>dashboard</span>
            <span>Dashboard</span>
        </a>

        @if(auth()->user() && auth()->user()->role === 'admin')
        <a class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('items.*') ? 'text-primary font-bold bg-surface-container-lowest shadow-sm' : 'text-slate-600 hover:bg-slate-200/50 hover:text-primary transition-all font-medium' }} font-body text-sm" href="{{ route('items.index') }}">
            <span class="material-symbols-outlined" {{ request()->routeIs('items.*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>inventory_2</span>
            <span>Inventory</span>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('categories.*') ? 'text-primary font-bold bg-surface-container-lowest shadow-sm' : 'text-slate-600 hover:bg-slate-200/50 hover:text-primary transition-all font-medium' }} font-body text-sm" href="{{ route('categories.index') }}">
            <span class="material-symbols-outlined" {{ request()->routeIs('categories.*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>category</span>
            <span>Categories</span>
        </a>
        @endif

        <a class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('stocks.*') ? 'text-primary font-bold bg-surface-container-lowest shadow-sm' : 'text-slate-600 hover:bg-slate-200/50 hover:text-primary transition-all font-medium' }} font-body text-sm" href="{{ route('stocks.index') }}">
            <span class="material-symbols-outlined" {{ request()->routeIs('stocks.*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>swap_horiz</span>
            <span>Stock History</span>
        </a>

        @if(auth()->user() && auth()->user()->role === 'admin')
        <a class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('reports.*') ? 'text-primary font-bold bg-surface-container-lowest shadow-sm' : 'text-slate-600 hover:bg-slate-200/50 hover:text-primary transition-all font-medium' }} font-body text-sm" href="{{ route('reports.stock') }}">
            <span class="material-symbols-outlined" {{ request()->routeIs('reports.*') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>description</span>
            <span>Laporan Stok</span>
        </a>
        @endif
    </div>

    <div class="mt-auto space-y-4">
        @if(auth()->user() && auth()->user()->role === 'admin')
        <a href="{{ route('items.create') }}" class="w-full py-3 px-4 rounded-lg bg-gradient-to-br from-primary to-primary-container text-white font-label font-medium text-sm flex items-center justify-center gap-2 hover:opacity-90 transition-opacity">
            <span class="material-symbols-outlined text-sm">add</span> Add New Item
        </a>
        @endif
        <div class="pt-4 border-t ghost-border space-y-2">
            <a class="flex items-center gap-3 px-4 py-2 rounded-lg text-slate-600 hover:bg-slate-200/50 hover:text-primary transition-all font-body text-sm font-medium" href="{{ route('profile.edit') }}">
                <span class="material-symbols-outlined text-lg">person</span> Profile
            </a>
            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                @csrf
            </form>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center gap-3 px-4 py-2 rounded-lg text-slate-600 hover:bg-slate-200/50 hover:text-primary transition-all font-body text-sm font-medium">
                <span class="material-symbols-outlined text-lg">logout</span> Log Out
            </a>
        </div>
    </div>
</nav>

<main class="flex-1 ml-0 md:ml-72 flex flex-col h-full bg-scenic overflow-y-auto">
    <header class="flex justify-between items-center w-full px-8 py-6 sticky top-0 z-30 bg-surface/80 backdrop-blur-xl">
        <button @click="sidebarOpen = true" class="md:hidden text-primary">
            <span class="material-symbols-outlined text-2xl">menu</span>
        </button>
        <div class="flex-1 max-w-xl hidden md:flex items-center">
            
        </div>
        <div class="flex items-center gap-6 ml-auto">
            <button class="text-on-surface-variant hover:text-primary transition-colors relative">
                <span class="material-symbols-outlined">notifications</span>
                <span class="absolute top-0.5 right-0.5 w-2 h-2 bg-error rounded-full border border-surface"></span>
            </button>
            <div class="h-6 w-px bg-outline-variant/30 hidden sm:block"></div>
            <div class="flex items-center gap-3 cursor-pointer hover:bg-surface-container-low p-1.5 rounded-full pr-4 transition-colors relative" x-data="{ userMenuOpen: false }" @click.away="userMenuOpen = false">
                <div @click="userMenuOpen = !userMenuOpen" class="flex items-center gap-3 relative focus:outline-none select-none">
                    <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold">
                        {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                    </div>
                    <span class="font-body text-sm font-medium text-on-surface hidden sm:block">{{ Auth::user()->name ?? 'User' }}</span>
                    <span class="material-symbols-outlined text-on-surface-variant text-sm hidden sm:block">expand_more</span>
                </div>
                <!-- Dropdown (Optional, but good for completeness) -->
                <div x-show="userMenuOpen" style="display: none" class="absolute top-full right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 border border-slate-100 z-50">
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Your profile</a>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sign out</a>
                </div>
            </div>
        </div>
    </header>

    <div class="p-4 sm:p-8 pb-24 mx-auto w-full max-w-7xl">
        <!-- Error Message Support -->
        @if (session('error'))
            <div class="mb-4 bg-error-container text-on-error-container p-4 rounded-lg flex items-center gap-3 shadow-sm">
                <span class="material-symbols-outlined">error</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif
        @if (session('success'))
            <div class="mb-4 bg-secondary-fixed text-on-secondary-fixed p-4 rounded-lg flex items-center gap-3 shadow-sm">
                <span class="material-symbols-outlined">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{ $slot }}
    </div>
</main>
</body>
</html>
