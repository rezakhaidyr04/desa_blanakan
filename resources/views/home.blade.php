@extends('layouts.app')

@section('title', 'Beranda Desa Blanakan')
@section('meta_description', 'Portal resmi Desa Blanakan berisi layanan publik, potensi desa, berita, pengumuman, dokumen publik, dan informasi warga.')

@section('content')
{{-- ===== HERO SECTION ===== --}}
<section class="relative bg-slate-900 overflow-hidden">
    {{-- Background Image + Gradient Overlay --}}
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950/90 via-teal-950/80 to-slate-900/90 z-10"></div>
        @php $heroImg = $sliders->first(); @endphp
        <img src="{{ $heroImg ? (\Illuminate\Support\Str::startsWith($heroImg->image, 'http') ? $heroImg->image : asset('storage/' . $heroImg->image)) : 'https://images.unsplash.com/photo-1544551763-77ef620b7274?auto=format&fit=crop&q=80' }}"
             alt="Desa Blanakan"
             class="w-full h-full object-cover opacity-40 scale-105">
    </div>

    {{-- Particles Canvas --}}
    <canvas id="particles-canvas" class="absolute inset-0 z-0 opacity-35 pointer-events-none"></canvas>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-28 md:pt-24 md:pb-36">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            {{-- Hero Left --}}
            <div class="lg:col-span-7 text-left">
                <div class="inline-flex items-center gap-2 py-1.5 px-3.5 rounded-full bg-teal-500/15 border border-teal-400/30 text-teal-200 text-xs font-semibold mb-6 backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Portal Resmi Pemerintah Desa Blanakan
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-[1.12]">
                    Membangun Desa <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-300 via-emerald-300 to-teal-200">Blanakan</span> yang Maju &amp; Melayani
                </h1>

                <p class="mt-5 max-w-2xl text-base sm:text-lg text-slate-300 leading-relaxed">
                    Pusat informasi resmi, layanan administrasi warga secara daring, transparansi keuangan, serta etalase potensi pesisir &amp; pertanian Kabupaten Subang.
                </p>

                <div class="mt-8 flex flex-wrap gap-3.5">
                    <a href="{{ route('layanan') }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 bg-teal-500 hover:bg-teal-400 text-white rounded-xl font-bold text-sm transition-all shadow-lg shadow-teal-500/30">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Ajukan Layanan Online
                    </a>
                    <a href="{{ route('layanan.track') }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-xl font-semibold text-sm backdrop-blur-md transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Lacak Pengajuan
                    </a>
                    <a href="{{ route('potensi') }}"
                       class="inline-flex items-center gap-2 px-5 py-3.5 text-teal-200 hover:text-white font-semibold text-sm transition-colors">
                        Jelajahi Potensi &rarr;
                    </a>
                </div>
            </div>

            {{-- Hero Right: Weather Widget --}}
            <div class="lg:col-span-5 h-64 sm:h-72 lg:h-80 w-full">
                @include('components.weather-widget')
            </div>
        </div>
    </div>

    {{-- Wave Divider --}}
    <div class="absolute bottom-0 left-0 w-full z-10 leading-none pointer-events-none">
        <svg class="relative block w-full h-[64px] sm:h-[88px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M985.66,92.83C906.67,72,823.78,31,432.84,37.8c-274.05,4.76-42.33-53.19-432.84,37.8L0,120H1200V0C1162.84,11.36,1069.66,112.33,985.66,92.83Z" class="fill-slate-50"></path>
        </svg>
    </div>
</section>

{{-- ===== QUICK SERVICE BAR ===== --}}
<section class="relative z-20 -mt-10 sm:-mt-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-2xl shadow-xl shadow-slate-900/5 border border-slate-100 p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Akses Cepat Layanan Surat &amp; Administrasi</h2>
                <p class="text-xs text-slate-500">Pilih jenis layanan untuk langsung mengisi formulir pengajuan online</p>
            </div>
            <a href="{{ route('layanan') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">Lihat Semua Layanan &rarr;</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            @php
                $quickServices = [
                    ['slug' => 'ektp', 'label' => 'e-KTP', 'desc' => 'Identitas Penduduk'],
                    ['slug' => 'kk', 'label' => 'Kartu Keluarga', 'desc' => 'Data Keluarga'],
                    ['slug' => 'akta', 'label' => 'Akta Kelahiran', 'desc' => 'Pencatatan Sipil'],
                    ['slug' => 'skck', 'label' => 'Pengantar SKCK', 'desc' => 'Kepolisian'],
                    ['slug' => 'surat-pengantar', 'label' => 'Surat Pengantar', 'desc' => 'Keterangan Umum'],
                    ['slug' => 'sktm', 'label' => 'SKTM', 'desc' => 'Keterangan Mampu'],
                ];
            @endphp
            @foreach($quickServices as $qs)
                <a href="{{ route('layanan.ajukan', $qs['slug']) }}"
                   class="group p-3.5 rounded-xl bg-slate-50 hover:bg-teal-50 border border-slate-100 hover:border-teal-200 transition-all flex flex-col justify-between">
                    <span class="text-sm font-bold text-slate-800 group-hover:text-teal-700">{{ $qs['label'] }}</span>
                    <span class="text-[11px] text-slate-400 group-hover:text-teal-600 mt-1">{{ $qs['desc'] }} &rarr;</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== LAYANAN UNGGULAN ===== --}}
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="section-badge mb-3">Pelayanan Publik</span>
            <h2 class="section-title">Layanan Kami untuk Anda</h2>
            <p class="mt-3 text-slate-600 text-sm sm:text-base">
                Kami berkomitmen memberikan pelayanan yang transparan, cepat, dan mudah diakses oleh seluruh warga Desa Blanakan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            <div class="public-card p-7 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 bg-teal-50 text-teal-600 rounded-2xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Layanan Administrasi</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-6">
                        Urus dokumen kependudukan dengan mudah — e-KTP, KK, Akta Kelahiran, SKCK, SKTM, dan surat pengantar lainnya secara online.
                    </p>
                </div>
                <a href="{{ route('layanan') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-teal-600 hover:text-teal-700">
                    Ajukan Sekarang <span>&rarr;</span>
                </a>
            </div>

            <div class="public-card p-7 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Potensi &amp; Wisata Desa</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-6">
                        Jelajahi kekayaan Blanakan mulai dari wisata Penangkaran Buaya, TPI yang ramai, tambak pesisir, hingga kuliner laut khas Subang.
                    </p>
                </div>
                <a href="{{ route('potensi') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-orange-600 hover:text-orange-700">
                    Jelajahi Potensi <span>&rarr;</span>
                </a>
            </div>

            <div class="public-card p-7 flex flex-col justify-between">
                <div>
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Transparansi &amp; Dokumen</h3>
                    <p class="text-sm text-slate-600 leading-relaxed mb-6">
                        Akses informasi APBDes, realisasi anggaran desa, peraturan desa, dan dokumen publik resmi secara terbuka bagi masyarakat.
                    </p>
                </div>
                <a href="{{ route('keuangan') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-600 hover:text-blue-700">
                    Lihat Transparansi <span>&rarr;</span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ===== STATISTIK DESA ===== --}}
<section class="bg-gradient-to-br from-slate-900 via-teal-950 to-slate-900 py-16 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-10">
            <p class="text-xs font-bold uppercase tracking-widest text-teal-300">Data Ringkas</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-white mt-1">Desa Blanakan dalam Angka</h2>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            @forelse($statistics as $statistic)
                <div class="p-6 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm text-center hover:bg-white/10 transition-colors">
                    <div class="text-3xl sm:text-4xl font-extrabold text-teal-300 mb-1.5">
                        {{ $statistic->display_value }}
                    </div>
                    <div class="text-slate-300 text-xs sm:text-sm font-medium">{{ $statistic->label }}</div>
                </div>
            @empty
                <div class="col-span-2 lg:col-span-4 p-6 text-center text-slate-300 text-sm">
                    Statistik desa belum tersedia.
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ===== BERITA & PENGUMUMAN TERKINI ===== --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            {{-- Berita Terbaru --}}
            <div class="lg:col-span-8">
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <span class="section-badge mb-2">Kabar Desa</span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('berita') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-700">Semua Berita &rarr;</a>
                </div>

                @if($latestPosts->isEmpty())
                    <div class="p-8 rounded-2xl bg-slate-50 border border-slate-100 text-center text-sm text-slate-500">
                        Belum ada berita yang diterbitkan.
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($latestPosts as $post)
                            <a href="{{ route('berita.detail', $post->slug) }}" class="public-card overflow-hidden flex flex-col group">
                                <div class="h-40 bg-slate-100 overflow-hidden">
                                    @if($post->image)
                                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-300">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-5 flex-1 flex flex-col justify-between">
                                    <div>
                                        <p class="text-[11px] font-semibold text-teal-600 mb-1.5">
                                            {{ ($post->published_at ?? $post->created_at)?->format('d M Y') }}
                                        </p>
                                        <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2 group-hover:text-teal-700 transition-colors">
                                            {{ $post->title }}
                                        </h3>
                                    </div>
                                    <span class="mt-4 inline-flex items-center text-xs font-semibold text-slate-500 group-hover:text-teal-600">
                                        Baca selengkapnya &rarr;
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Pengumuman Terbaru --}}
            <div class="lg:col-span-4">
                <div class="flex items-end justify-between mb-8">
                    <div>
                        <span class="section-badge mb-2">Informasi</span>
                        <h2 class="text-2xl font-extrabold text-slate-900">Pengumuman</h2>
                    </div>
                    <a href="{{ route('pengumuman') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-700">Lihat Semua &rarr;</a>
                </div>

                <div class="bg-slate-50 rounded-2xl border border-slate-100 divide-y divide-slate-200/70 overflow-hidden">
                    @forelse($latestAnnouncements as $announcement)
                        <a href="{{ route('pengumuman') }}" class="block p-5 hover:bg-white transition-colors">
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-800">
                                    Pengumuman
                                </span>
                                <span class="text-[11px] text-slate-400">
                                    {{ $announcement->event_date?->format('d M Y') ?? $announcement->created_at?->format('d M Y') }}
                                </span>
                            </div>
                            <h3 class="font-semibold text-sm text-slate-800 leading-snug line-clamp-2">{{ $announcement->title }}</h3>
                        </a>
                    @empty
                        <div class="p-8 text-center text-sm text-slate-400">
                            Belum ada pengumuman aktif saat ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== MAP SECTION ===== --}}
<section class="py-20 bg-slate-50 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="section-badge mb-3">Peta Wilayah</span>
            <h2 class="section-title">Temukan Lokasi Kami</h2>
            <p class="mt-3 text-slate-600 text-sm sm:text-base">
                Desa Blanakan terletak di pesisir utara Kabupaten Subang, berbatasan langsung dengan Laut Jawa dan mudah dijangkau dari jalur Pantura.
            </p>
        </div>

        <div class="bg-white p-3 rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-100">
            <div id="map" class="!rounded-2xl"></div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var map = L.map('map', {
                    scrollWheelZoom: false,
                    dragging: !L.Browser.mobile,
                    tap: false
                }).setView([-6.2847, 107.6946], 13);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                }).addTo(map);

                var locations = [
                    { lat: -6.2847, lng: 107.6946, title: "Kantor Desa Blanakan", icon: '🏛️' },
                    { lat: -6.2750, lng: 107.7000, title: "TPI Blanakan", icon: '🐟' },
                    { lat: -6.2700, lng: 107.6900, title: "Penangkaran Buaya", icon: '🐊' }
                ];

                locations.forEach(function(loc) {
                    var marker = L.marker([loc.lat, loc.lng]).addTo(map);
                    marker.bindPopup(`<b>${loc.icon} ${loc.title}</b>`).openPopup();
                });
            });

            (function() {
                const canvas = document.getElementById('particles-canvas');
                if (!canvas) return;
                const ctx = canvas.getContext('2d');
                let width, height;
                let particles = [];

                function resize() {
                    width = canvas.width = canvas.offsetWidth;
                    height = canvas.height = canvas.offsetHeight;
                }

                class Particle {
                    constructor() { this.reset(); }
                    reset() {
                        this.x = Math.random() * width;
                        this.y = Math.random() * height;
                        this.vx = (Math.random() - 0.5) * 0.4;
                        this.vy = (Math.random() - 0.5) * 0.4;
                        this.radius = Math.random() * 2 + 1;
                        this.alpha = Math.random() * 0.45 + 0.1;
                        this.color = Math.random() > 0.5 ? '20, 184, 166' : '94, 234, 212';
                    }
                    update() {
                        this.x += this.vx;
                        this.y += this.vy;
                        if (this.x < 0 || this.x > width) this.vx *= -1;
                        if (this.y < 0 || this.y > height) this.vy *= -1;
                    }
                    draw() {
                        ctx.beginPath();
                        ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                        ctx.fillStyle = `rgba(${this.color}, ${this.alpha})`;
                        ctx.fill();
                    }
                }

                function init() {
                    resize();
                    particles = [];
                    for (let i = 0; i < 45; i++) particles.push(new Particle());
                }

                function animate() {
                    ctx.clearRect(0, 0, width, height);
                    particles.forEach(p => { p.update(); p.draw(); });
                    requestAnimationFrame(animate);
                }

                window.addEventListener('resize', init);
                init();
                animate();
            })();
        </script>
    </div>
</section>
@endsection
