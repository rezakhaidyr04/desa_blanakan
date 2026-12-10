<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Desa Blanakan - Kecamatan Blanakan, Subang')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Desa Blanakan, Kecamatan Blanakan, Kabupaten Subang.')">
    <meta name="theme-color" content="#0f766e">
    <meta property="og:title" content="@yield('title', 'Desa Blanakan - Kecamatan Blanakan, Subang')">
    <meta property="og:description" content="@yield('meta_description', 'Portal resmi Desa Blanakan, Kecamatan Blanakan, Kabupaten Subang.')">
    <meta property="og:type" content="website">
    @stack('head')
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .glass-nav {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(229, 231, 235, 0.5);
        }
        .marquee-container { overflow: hidden; white-space: nowrap; }
        .marquee-content { display: inline-block; animation: marquee 20s linear infinite; }
        @keyframes marquee { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }
        #map { height: 400px; width: 100%; border-radius: 1rem; z-index: 10; }
        
        /* Fix for Leaflet tiles breaking in Tailwind */
        .leaflet-pane img, 
        .leaflet-tile, 
        .leaflet-marker-icon, 
        .leaflet-marker-shadow {
            max-width: none !important;
            max-height: none !important;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <x-flash-toasts />

    <!-- Navbar -->
    <nav class="fixed w-full z-50 transition-all duration-300 glass-nav" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center gap-6">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-teal-600 rounded-lg flex items-center justify-center text-white font-bold text-base shadow shadow-teal-600/30">B</div>
                    <div class="leading-tight">
                        <div class="text-base font-bold text-slate-900 tracking-tight">Desa Blanakan</div>
                        <div class="text-[10px] text-teal-600 font-medium -mt-0.5">Kabupaten Subang</div>
                    </div>
                </a>

                <!-- Desktop Menu -->
                @php
                    $isDesaActive = request()->routeIs('profil', 'potensi', 'keuangan', 'galeri');
                    $isLayananActive = request()->routeIs('layanan*', 'prosedur*', 'dokumen*');
                    $isInfoActive = request()->routeIs('berita*', 'pengumuman');
                @endphp
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}"
                       class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('home') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:text-teal-600 hover:bg-slate-50' }}">
                        Beranda
                    </a>

                    <!-- Profil & Desa Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button type="button" @click="open = !open" @click.away="open = false"
                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-sm font-medium transition-colors {{ $isDesaActive ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:text-teal-600 hover:bg-slate-50' }}">
                            <span>Tentang Desa</span>
                            <svg class="w-3.5 h-3.5 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" x-transition style="display: none;"
                             class="absolute left-0 mt-1.5 w-52 bg-white rounded-xl shadow-xl border border-slate-100 py-1.5 z-50">
                            <a href="{{ route('profil') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('profil') ? 'text-teal-700 bg-teal-50 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-teal-600' }}">Profil Desa</a>
                            <a href="{{ route('potensi') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('potensi') ? 'text-teal-700 bg-teal-50 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-teal-600' }}">Potensi Desa</a>
                            <a href="{{ route('keuangan') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('keuangan') ? 'text-teal-700 bg-teal-50 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-teal-600' }}">Transparansi Keuangan</a>
                            <a href="{{ route('galeri') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('galeri') ? 'text-teal-700 bg-teal-50 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-teal-600' }}">Galeri</a>
                        </div>
                    </div>

                    <!-- Layanan Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button type="button" @click="open = !open" @click.away="open = false"
                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-sm font-medium transition-colors {{ $isLayananActive ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:text-teal-600 hover:bg-slate-50' }}">
                            <span>Layanan</span>
                            <svg class="w-3.5 h-3.5 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" x-transition style="display: none;"
                             class="absolute left-0 mt-1.5 w-52 bg-white rounded-xl shadow-xl border border-slate-100 py-1.5 z-50">
                            <a href="{{ route('layanan') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('layanan', 'layanan.ajukan', 'layanan.success') ? 'text-teal-700 bg-teal-50 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-teal-600' }}">Ajukan Layanan</a>
                            <a href="{{ route('layanan.track') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('layanan.track', 'layanan.check-status') ? 'text-teal-700 bg-teal-50 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-teal-600' }}">Lacak Pengajuan</a>
                            <a href="{{ route('prosedur-index') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('prosedur*') ? 'text-teal-700 bg-teal-50 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-teal-600' }}">Prosedur Layanan</a>
                            <a href="{{ route('dokumen') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('dokumen') ? 'text-teal-700 bg-teal-50 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-teal-600' }}">Dokumen Publik</a>
                        </div>
                    </div>

                    <!-- Informasi Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button type="button" @click="open = !open" @click.away="open = false"
                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-sm font-medium transition-colors {{ $isInfoActive ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:text-teal-600 hover:bg-slate-50' }}">
                            <span>Informasi</span>
                            <svg class="w-3.5 h-3.5 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" x-transition style="display: none;"
                             class="absolute left-0 mt-1.5 w-52 bg-white rounded-xl shadow-xl border border-slate-100 py-1.5 z-50">
                            <a href="{{ route('berita') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('berita*') ? 'text-teal-700 bg-teal-50 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-teal-600' }}">Berita Desa</a>
                            <a href="{{ route('pengumuman') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('pengumuman') ? 'text-teal-700 bg-teal-50 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-teal-600' }}">Pengumuman &amp; Agenda</a>
                        </div>
                    </div>

                    <a href="{{ route('kontak') }}"
                       class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('kontak') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:text-teal-600 hover:bg-slate-50' }}">
                        Kontak
                    </a>
                </div>

                <!-- Right Actions -->
                <div class="hidden md:flex items-center gap-2 flex-shrink-0">
                    <!-- Search -->
                    <button id="search-toggle" data-search-trigger class="p-2 rounded-lg text-slate-500 hover:text-teal-600 hover:bg-slate-100 transition-colors" title="Cari" aria-label="Buka pencarian">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>

                    @auth
                        <!-- User dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false"
                                class="flex items-center gap-2 px-3 py-1.5 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100 transition-colors">
                                <div class="w-6 h-6 bg-teal-100 text-teal-700 rounded-full flex items-center justify-center text-xs font-bold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="max-w-[80px] truncate">{{ auth()->user()->name }}</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open" x-transition
                                 class="absolute right-0 mt-1 w-44 bg-white rounded-xl shadow-xl border border-slate-100 py-1 z-50">
                                <a href="{{ auth()->user()->is_admin ? route('admin.settings.index') : route('user.settings') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/></svg>
                                    Setelan
                                </a>
                                @if(auth()->user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18"/></svg>
                                    Dashboard Admin
                                </a>
                                @endif
                                <div class="border-t border-slate-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-sm text-red-500 hover:bg-red-50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-1.5 text-sm font-medium text-slate-600 hover:text-teal-600 transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="px-4 py-1.5 bg-teal-600 text-white text-sm font-medium rounded-lg hover:bg-teal-700 transition-all shadow shadow-teal-600/20">Daftar</a>
                    @endauth
                </div>

                <!-- Mobile Menu Buttons -->
                <div class="md:hidden flex items-center gap-1">
                    <button data-search-trigger class="text-slate-600 hover:text-teal-600 focus:outline-none p-2" aria-label="Buka pencarian">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                    <button id="mobile-menu-button" class="text-slate-600 hover:text-slate-900 focus:outline-none p-2" aria-label="Buka menu">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
            
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-slate-100 shadow-xl max-h-[80vh] overflow-y-auto">
            <div class="flex flex-col space-y-1 px-4 py-4">
                <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('home') ? 'bg-teal-50 text-teal-700' : 'text-slate-700 hover:bg-slate-50' }}">Beranda</a>

                <p class="px-4 pt-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Tentang Desa</p>
                <a href="{{ route('profil') }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('profil') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50' }}">Profil Desa</a>
                <a href="{{ route('potensi') }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('potensi') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50' }}">Potensi Desa</a>
                <a href="{{ route('keuangan') }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('keuangan') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50' }}">Transparansi Keuangan</a>
                <a href="{{ route('galeri') }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('galeri') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50' }}">Galeri</a>

                <p class="px-4 pt-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Layanan</p>
                <a href="{{ route('layanan') }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('layanan', 'layanan.ajukan') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50' }}">Ajukan Layanan</a>
                <a href="{{ route('layanan.track') }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('layanan.track') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50' }}">Lacak Pengajuan</a>
                <a href="{{ route('prosedur-index') }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('prosedur*') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50' }}">Prosedur Layanan</a>
                <a href="{{ route('dokumen') }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('dokumen') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50' }}">Dokumen Publik</a>

                <p class="px-4 pt-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Informasi</p>
                <a href="{{ route('berita') }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('berita*') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50' }}">Berita Desa</a>
                <a href="{{ route('pengumuman') }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ request()->routeIs('pengumuman') ? 'bg-teal-50 text-teal-700' : 'text-slate-600 hover:bg-slate-50' }}">Pengumuman &amp; Agenda</a>
                <a href="{{ route('kontak') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('kontak') ? 'bg-teal-50 text-teal-700' : 'text-slate-700 hover:bg-slate-50' }}">Kontak</a>

                <div class="border-t border-slate-100 my-2 pt-2">
                @auth
                    <div class="px-4 pb-1 text-xs text-slate-400">Masuk sebagai <strong class="text-slate-700">{{ auth()->user()->name }}</strong></div>
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-teal-700 bg-teal-50 mb-1">Dashboard Admin</a>
                    @endif
                    <a href="{{ auth()->user()->is_admin ? route('admin.settings.index') : route('user.settings') }}" class="block px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50">
                        Setelan
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="px-4 mt-1">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2.5 rounded-xl text-sm font-semibold bg-red-50 text-red-600 hover:bg-red-100">Keluar</button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-2 px-2">
                        <a href="{{ route('login') }}" class="text-center px-4 py-2.5 rounded-xl text-sm font-semibold border border-slate-200 text-slate-700 hover:bg-slate-50">Masuk</a>
                        <a href="{{ route('register') }}" class="text-center px-4 py-2.5 rounded-xl text-sm font-semibold bg-teal-600 text-white hover:bg-teal-700">Daftar</a>
                    </div>
                @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Search Modal -->
    <div id="search-modal" class="fixed inset-0 z-[70] bg-slate-900/50 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300" role="dialog" aria-modal="true" aria-label="Pencarian">
        <div class="absolute inset-x-0 top-0 p-4 transform -translate-y-full transition-transform duration-300 bg-white shadow-2xl" id="search-panel">
            <div class="max-w-4xl mx-auto">
                <div class="flex items-center gap-4">
                    <div class="relative flex-1">
                        <input id="search-input" type="text" placeholder="Cari layanan, berita, atau informasi..." autocomplete="off" class="w-full pl-12 pr-4 py-4 bg-slate-50 border-none rounded-xl text-lg focus:ring-2 focus:ring-teal-500 outline-none">
                        <svg class="w-6 h-6 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <button id="search-close" class="p-2 text-slate-500 hover:text-red-500 transition-colors" aria-label="Tutup pencarian">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div id="search-results" class="mt-4 hidden">
                    <div class="rounded-2xl border border-slate-100 bg-white shadow-sm overflow-hidden">
                        <div class="px-4 py-3 text-xs font-semibold text-slate-500 bg-slate-50">Hasil</div>
                        <div id="search-results-list" class="divide-y divide-slate-100"></div>
                    </div>
                    <div class="mt-2 text-xs text-slate-500">Tips: tekan <span class="font-semibold">Enter</span> untuk membuka hasil pertama, <span class="font-semibold">Esc</span> untuk menutup.</div>
                </div>
            </div>
        </div>
    </div>


    <!-- Main Content -->
    <main class="flex-grow pt-16">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-1">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 bg-teal-500 rounded flex items-center justify-center text-white font-bold text-lg">B</div>
                        <span class="text-xl font-bold text-white">Desa Blanakan</span>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Mewujudkan Desa Blanakan yang Maju, Sejahtera, dan Berdaya Saing melalui Pemanfaatan Potensi Lokal.
                    </p>
                </div>
                
                <div>
                    <h3 class="text-white font-semibold mb-4">Tautan Cepat</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('profil') }}" class="hover:text-teal-400 transition-colors">Profil Desa</a></li>
                        <li><a href="{{ route('potensi') }}" class="hover:text-teal-400 transition-colors">Potensi Wisata</a></li>
                        <li><a href="{{ route('layanan') }}" class="hover:text-teal-400 transition-colors">Layanan Publik</a></li>
                        <li><a href="{{ route('berita') }}" class="hover:text-teal-400 transition-colors">Kabar Desa</a></li>
                    </ul>
                </div>

                @php
                    $footerAddress = \App\Models\Setting::get('address', 'Jl. Raya Blanakan No. 1, Kec. Blanakan, Kab. Subang, Jawa Barat');
                    $footerEmail = \App\Models\Setting::get('email', 'pemdes.blanakan@subang.go.id');
                    $footerFacebook = \App\Models\Setting::get('facebook', 'https://facebook.com/desablanakan');
                    $footerInstagram = \App\Models\Setting::get('instagram', 'https://instagram.com/desablanakan');
                    $footerTwitter = \App\Models\Setting::get('twitter', 'https://twitter.com/desablanakan');
                    $footerYoutube = \App\Models\Setting::get('youtube', 'https://youtube.com/@desablanakan');
                    $footerWhatsapp = preg_replace('/\D+/', '', (string) \App\Models\Setting::get('whatsapp', '6281234567890')) ?: '6281234567890';
                @endphp

                <div>
                    <h3 class="text-white font-semibold mb-4">Hubungi Kami</h3>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-teal-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>{{ $footerAddress }}</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-teal-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>{{ $footerEmail }}</span>
                        </li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-white font-semibold mb-4">Jam Pelayanan</h3>
                    <ul class="space-y-2 text-sm">
                        <li class="flex justify-between"><span>Senin - Kamis</span> <span>08:00 - 15:00</span></li>
                        <li class="flex justify-between"><span>Jumat</span> <span>08:00 - 11:00</span></li>
                        <li class="flex justify-between text-slate-500"><span>Sabtu - Minggu</span> <span>Tutup</span></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-slate-800 mt-12 pt-8">
                <!-- Social Media -->
                <div class="flex justify-center gap-4 mb-6">
                    @if($footerFacebook)
                    <a href="{{ $footerFacebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-10 h-10 bg-slate-800 hover:bg-blue-600 rounded-full flex items-center justify-center text-slate-400 hover:text-white transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    @endif
                    @if($footerInstagram)
                    <a href="{{ $footerInstagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-10 h-10 bg-slate-800 hover:bg-pink-600 rounded-full flex items-center justify-center text-slate-400 hover:text-white transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    @endif
                    @if($footerTwitter)
                    <a href="{{ $footerTwitter }}" target="_blank" rel="noopener noreferrer" aria-label="Twitter" class="w-10 h-10 bg-slate-800 hover:bg-sky-500 rounded-full flex items-center justify-center text-slate-400 hover:text-white transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                    </a>
                    @endif
                    @if($footerYoutube)
                    <a href="{{ $footerYoutube }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="w-10 h-10 bg-slate-800 hover:bg-red-600 rounded-full flex items-center justify-center text-slate-400 hover:text-white transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                    @endif
                </div>
                
                <div class="text-center text-sm text-slate-500">
                    &copy; {{ date('Y') }} Pemerintah Desa Blanakan. All rights reserved.
                </div>

            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/{{ $footerWhatsapp }}?text=Halo%20Pemerintah%20Desa%20Blanakan,%20saya%20ingin%20bertanya" target="_blank" rel="noopener noreferrer"
       class="fixed bottom-24 right-8 w-14 h-14 bg-green-500 hover:bg-green-600 text-white rounded-full shadow-lg hover:shadow-xl transition-all z-40 flex items-center justify-center"
       aria-label="Hubungi via WhatsApp">
        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.8 11.8 0 0012.06 0C5.43 0 .04 5.39.04 12.02c0 2.11.55 4.17 1.59 5.99L0 24l6.16-1.61a11.97 11.97 0 005.9 1.5h.01c6.63 0 12.02-5.39 12.02-12.02 0-3.2-1.25-6.2-3.57-8.39zM12.07 22.1h-.01c-1.88 0-3.72-.5-5.32-1.45l-.38-.23-3.65.95.98-3.56-.25-.39a9.92 9.92 0 01-1.52-5.36C1.92 6.55 6.32 2.15 12.06 2.15c2.78 0 5.39 1.08 7.35 3.04a9.77 9.77 0 012.86 6.83c0 5.74-4.41 10.08-10.2 10.08zm5.74-7.42c-.31-.16-1.84-.91-2.13-1.02-.29-.11-.5-.16-.71.16-.2.31-.82 1.02-1.01 1.23-.19.2-.37.23-.68.08-.31-.16-1.31-.48-2.49-1.53-.92-.82-1.54-1.84-1.72-2.15-.18-.31-.02-.48.13-.64.14-.14.31-.37.47-.55.16-.18.21-.31.31-.52.1-.2.05-.39-.02-.55-.08-.16-.71-1.71-.98-2.34-.26-.62-.53-.54-.71-.55h-.6c-.2 0-.52.08-.79.39-.27.31-1.04 1.02-1.04 2.49s1.07 2.9 1.22 3.1c.16.2 2.1 3.2 5.1 4.49.71.31 1.26.49 1.7.62.71.23 1.36.2 1.87.12.57-.08 1.84-.75 2.1-1.47.26-.71.26-1.32.18-1.47-.08-.16-.29-.25-.6-.41z"/></svg>
    </a>

    <!-- Back to Top Button -->
    <button id="back-to-top" class="fixed bottom-8 right-8 w-12 h-12 bg-teal-600 hover:bg-teal-700 text-white rounded-full shadow-lg hover:shadow-xl transition-all opacity-0 pointer-events-none z-40 flex items-center justify-center">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
        </svg>
    </button>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
</body>
</html>
