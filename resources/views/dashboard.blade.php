<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>The Clinical Curator - Inventory Dashboard</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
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
<body class="font-body text-on-surface antialiased flex h-screen overflow-hidden bg-surface">

<nav class="h-screen w-72 flex flex-col fixed left-0 top-0 bg-surface-container-low border-r border-slate-200/15 z-50 p-6 space-y-8 hidden md:flex">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-lg bg-primary-container flex items-center justify-center text-on-primary-container shadow-sm">
            <span class="material-symbols-outlined text-2xl">medical_services</span>
        </div>
        <div>
            <h1 class="font-headline text-xl font-bold text-primary tracking-tighter">Curator Admin</h1>
            <p class="font-label text-xs text-on-surface-variant mt-0.5">Central Inventory</p>
        </div>
    </div>

    <div class="flex-1 flex flex-col space-y-2 pt-4">
        <!-- ACTIVE TAB -->
        <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-primary font-bold bg-surface-container-lowest shadow-sm font-body text-sm" href="{{ route('dashboard') }}">
            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">dashboard</span>
            <span>Dashboard</span>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-200/50 hover:text-primary transition-all font-body text-sm font-medium" href="#">
            <span class="material-symbols-outlined">inventory_2</span>
            <span>Inventory</span>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-200/50 hover:text-primary transition-all font-body text-sm font-medium" href="#">
            <span class="material-symbols-outlined">category</span>
            <span>Categories</span>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-600 hover:bg-slate-200/50 hover:text-primary transition-all font-body text-sm font-medium" href="#">
            <span class="material-symbols-outlined">swap_horiz</span>
            <span>Stock History</span>
        </a>
    </div>

    <div class="mt-auto space-y-4">
        <button class="w-full py-3 px-4 rounded-lg bg-gradient-to-br from-primary to-primary-container text-white font-label font-medium text-sm flex items-center justify-center gap-2 hover:opacity-90 transition-opacity">
            <span class="material-symbols-outlined text-sm">add</span> Add New Item
        </button>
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
    <header class="flex justify-between items-center w-full px-8 py-6 sticky top-0 z-40 bg-surface/80 backdrop-blur-xl">
        <button class="md:hidden text-primary">
            <span class="material-symbols-outlined text-2xl">menu</span>
        </button>
        <div class="flex-1 max-w-xl hidden md:flex items-center">
            <div class="relative w-full max-w-md group">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant group-focus-within:text-primary transition-colors">search</span>
                <input class="w-full bg-surface-container-low text-on-surface placeholder:text-on-surface-variant/50 rounded-full py-2.5 pl-12 pr-4 text-sm font-body focus:outline-none focus:ring-0 focus:bg-surface-container-lowest focus:shadow-[0_0_0_2px_rgba(0,52,43,0.15)] transition-all" placeholder="Search inventory..." type="text"/>
            </div>
        </div>
        <div class="flex items-center gap-6 ml-auto">
            <button class="text-on-surface-variant hover:text-primary transition-colors relative">
                <span class="material-symbols-outlined">notifications</span>
                <span class="absolute top-0.5 right-0.5 w-2 h-2 bg-error rounded-full border border-surface"></span>
            </button>
            <div class="h-6 w-px bg-outline-variant/30 hidden sm:block"></div>
            <div class="flex items-center gap-3 cursor-pointer hover:bg-surface-container-low p-1.5 rounded-full pr-4 transition-colors" onclick="window.location.href='{{ route('profile.edit') }}'">
                <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center font-bold">
                    {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                </div>
                <span class="font-body text-sm font-medium text-on-surface hidden sm:block">{{ Auth::user()->name ?? 'User' }}</span>
                <span class="material-symbols-outlined text-on-surface-variant text-sm hidden sm:block">expand_more</span>
            </div>
        </div>
    </header>

    <div class="p-8 pb-24 max-w-7xl mx-auto w-full space-y-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h2 class="font-headline text-3xl md:text-4xl font-extrabold text-primary tracking-tight">Inventory Overview</h2>
                <p class="font-body text-on-surface-variant mt-2 text-sm max-w-2xl">Real-time status of items, categories, and stock transactions across the facility.</p>
            </div>
            <div class="flex gap-3">
                <button class="px-4 py-2 rounded-lg bg-inverse-surface text-inverse-on-surface font-label text-sm font-medium flex items-center gap-2 hover:bg-opacity-90 transition-all">
                    <span class="material-symbols-outlined text-[18px]">download</span> Export Report
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-surface-container-lowest rounded-xl p-6 ambient-shadow hover:bg-surface-bright transition-colors group relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-primary-fixed/20 rounded-full blur-2xl group-hover:bg-primary-fixed/30 transition-all"></div>
                <div class="flex justify-between items-start mb-6 relative">
                    <div class="p-2 bg-surface-container-low text-primary-container rounded-lg">
                        <span class="material-symbols-outlined">inventory_2</span>
                    </div>
                </div>
                <div class="relative">
                    <p class="font-headline text-3xl font-bold text-on-surface">{{ number_format($totalItems) }}</p>
                    <p class="font-label text-sm text-on-surface-variant mt-1">Total Items in Stock</p>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-xl p-6 ambient-shadow hover:bg-surface-bright transition-colors group relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-tertiary-fixed/20 rounded-full blur-2xl group-hover:bg-tertiary-fixed/30 transition-all"></div>
                <div class="flex justify-between items-start mb-6 relative">
                    <div class="p-2 bg-surface-container-low text-tertiary-container rounded-lg">
                        <span class="material-symbols-outlined">category</span>
                    </div>
                </div>
                <div class="relative">
                    <p class="font-headline text-3xl font-bold text-on-surface">{{ number_format($totalCategories) }}</p>
                    <p class="font-label text-sm text-on-surface-variant mt-1">Active Categories</p>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-xl p-6 ambient-shadow hover:bg-surface-bright transition-colors group relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-secondary-fixed/20 rounded-full blur-2xl group-hover:bg-secondary-fixed/30 transition-all"></div>
                <div class="flex justify-between items-start mb-6 relative">
                    <div class="p-2 bg-surface-container-low text-secondary rounded-lg">
                        <span class="material-symbols-outlined">input</span>
                    </div>
                </div>
                <div class="relative">
                    <p class="font-headline text-3xl font-bold text-on-surface">+{{ number_format($todayStockIn) }} <span class="text-lg text-on-surface-variant font-normal">units</span></p>
                    <p class="font-label text-sm text-on-surface-variant mt-1">Today's Stock In</p>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-xl p-6 ambient-shadow hover:bg-surface-bright transition-colors group relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-primary-container/10 rounded-full blur-2xl group-hover:bg-primary-container/20 transition-all"></div>
                <div class="flex justify-between items-start mb-6 relative">
                    <div class="p-2 bg-primary text-on-primary rounded-lg shadow-sm">
                        <span class="material-symbols-outlined">account_balance_wallet</span>
                    </div>
                </div>
                <div class="relative">
                    <p class="font-headline text-3xl font-bold text-primary">N/A</p>
                    <p class="font-label text-sm text-on-surface-variant mt-1">Total Asset Value</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-surface-container-lowest rounded-xl p-6 ambient-shadow flex flex-col h-[420px]">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="font-headline text-lg font-bold text-on-surface">Stock Movement Summary</h3>
                        <p class="font-label text-xs text-on-surface-variant mt-1">Mocked chart layout maintained</p>
                    </div>
                </div>
                <div class="flex-1 relative w-full mt-4 flex items-end pb-8">
                    <!-- Kept original CSS chart intact as requested by design -->
                    <div class="absolute left-10 right-0 top-4 bottom-8 overflow-hidden rounded-bl-sm rounded-br-sm">
                        <svg class="absolute inset-0 h-full w-full" preserveaspectratio="none" viewbox="0 0 100 100">
                            <defs>
                                <lineargradient id="primaryGrad" x1="0" x2="0" y1="0" y2="1">
                                    <stop offset="0%" stop-color="rgba(0, 77, 64, 0.2)"></stop>
                                    <stop offset="100%" stop-color="rgba(0, 77, 64, 0)"></stop>
                                </lineargradient>
                            </defs>
                            <path d="M0,60 Q15,40 30,55 T50,30 T70,45 T85,20 T100,25 L100,100 L0,100 Z" fill="url(#primaryGrad)"></path>
                            <path d="M0,60 Q15,40 30,55 T50,30 T70,45 T85,20 T100,25" fill="none" stroke="#004d40" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-surface-container-lowest rounded-xl ambient-shadow flex flex-col h-[420px] overflow-hidden">
                <div class="p-6 pb-4 border-b ghost-border bg-surface-container-lowest sticky top-0 z-10 flex justify-between items-center">
                    <div>
                        <h3 class="font-headline text-lg font-bold text-on-surface flex items-center gap-2">Recent Activities</h3>
                    </div>
                </div>
                <div class="flex-1 overflow-y-auto p-4 flex flex-col items-center justify-center text-center text-on-surface-variant">
                    <span class="material-symbols-outlined text-4xl mb-2 opacity-50">history</span>
                    <p class="text-sm font-medium">No recent activities available.</p>
                </div>
            </div>
        </div>
    </div>
</main>

</body>
</html>
