@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
{{-- Welcome Banner --}}
<div class="relative overflow-hidden bg-gradient-to-r from-teal-600 to-emerald-600 rounded-2xl p-6 sm:p-7 text-white shadow-sm mb-6">
    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-teal-100 text-xs font-semibold uppercase tracking-wider">Selamat datang kembali</p>
            <h2 class="text-xl sm:text-2xl font-bold mt-1">Halo, {{ auth()->user()->name }}!</h2>
            <p class="text-teal-100 text-sm mt-1">Kelola konten, data desa, pengajuan layanan, dan pesan warga dari satu tempat.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.posts.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-teal-700 hover:bg-teal-50 text-sm font-semibold rounded-xl shadow-sm transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tulis Berita
            </a>
            <a href="{{ route('admin.service-requests.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/15 hover:bg-white/25 text-white text-sm font-semibold rounded-xl backdrop-blur transition-colors border border-white/20">
                Pengajuan Layanan
            </a>
        </div>
    </div>
    <div class="absolute -right-8 -top-8 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
    <div class="absolute -bottom-10 right-24 w-32 h-32 bg-emerald-400/20 rounded-full blur-xl"></div>
</div>

{{-- Stats Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Berita</p>
                <p class="text-3xl font-bold text-slate-800 mt-1.5">{{ $stats['total_posts'] }}</p>
            </div>
            <div class="w-12 h-12 bg-teal-50 rounded-2xl flex items-center justify-center text-teal-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            </div>
        </div>
        <a href="{{ route('admin.posts.index') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-teal-600 hover:text-teal-700">
            Kelola berita <span>&rarr;</span>
        </a>
    </div>

    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Galeri Foto</p>
                <p class="text-3xl font-bold text-slate-800 mt-1.5">{{ $stats['total_galleries'] }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-50 rounded-2xl flex items-center justify-center text-purple-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
        </div>
        <a href="{{ route('admin.galleries.index') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-purple-600 hover:text-purple-700">
            Kelola galeri <span>&rarr;</span>
        </a>
    </div>

    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Perangkat Desa</p>
                <p class="text-3xl font-bold text-slate-800 mt-1.5">{{ $stats['total_officials'] }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>
        <a href="{{ route('admin.officials.index') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-blue-600 hover:text-blue-700">
            Lihat perangkat <span>&rarr;</span>
        </a>
    </div>

    <div class="stat-card">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pesan Masuk</p>
                <div class="flex items-baseline gap-2 mt-1.5">
                    <p class="text-3xl font-bold text-slate-800">{{ $stats['total_messages'] }}</p>
                    @if($stats['unread_messages'] > 0)
                        <span class="badge badge-red">{{ $stats['unread_messages'] }} baru</span>
                    @endif
                </div>
            </div>
            <div class="w-12 h-12 bg-rose-50 rounded-2xl flex items-center justify-center text-rose-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
        </div>
        <a href="{{ route('admin.messages.index') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-rose-600 hover:text-rose-700">
            Buka kotak masuk <span>&rarr;</span>
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Recent Posts --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="text-base font-bold text-slate-800">Berita Terbaru</h3>
                <p class="text-xs text-slate-400">Publikasi terkini di portal desa</p>
            </div>
            <a href="{{ route('admin.posts.create') }}" class="btn-primary !py-2 !px-3 !text-xs">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah
            </a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($stats['recent_posts'] as $post)
                <div class="px-6 py-4 flex items-center gap-4 table-row">
                    @if($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-12 h-12 object-cover rounded-xl flex-shrink-0 border border-slate-100">
                    @else
                        <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <h4 class="font-semibold text-sm text-slate-800 truncate">{{ $post->title }}</h4>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $post->created_at->format('d M Y') }}</p>
                    </div>
                    <a href="{{ route('admin.posts.edit', $post) }}"
                       class="p-2 rounded-xl text-slate-400 hover:text-teal-600 hover:bg-teal-50 transition-colors"
                       title="Edit berita">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </a>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-400">
                    Belum ada berita yang diterbitkan.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Recent Messages --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="text-base font-bold text-slate-800">Pesan Terbaru</h3>
                <p class="text-xs text-slate-400">Aspirasi &amp; pertanyaan warga</p>
            </div>
            <a href="{{ route('admin.messages.index') }}" class="text-teal-600 hover:text-teal-700 text-xs font-semibold">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($stats['recent_messages'] as $message)
                <a href="{{ route('admin.messages.show', $message) }}" class="px-6 py-4 flex items-start gap-3.5 table-row block">
                    <div class="w-10 h-10 bg-teal-50 text-teal-700 rounded-xl flex items-center justify-center flex-shrink-0 font-bold text-sm">
                        {{ strtoupper(substr($message->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="font-semibold text-sm text-slate-800 truncate">{{ $message->name }}</h4>
                            <span class="text-[11px] text-slate-400 flex-shrink-0">{{ $message->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-xs text-slate-600 truncate mt-0.5">{{ $message->subject }}</p>
                        @if($message->status === 'unread')
                            <span class="inline-flex items-center gap-1 mt-1.5 text-[11px] font-semibold text-rose-600">
                                <span class="w-1.5 h-1.5 bg-rose-500 rounded-full"></span> Belum dibaca
                            </span>
                        @endif
                    </div>
                </a>
            @empty
                <div class="p-8 text-center text-sm text-slate-400">
                    Belum ada pesan masuk.
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="mt-6 card p-6">
    <h3 class="text-base font-bold text-slate-800 mb-4">Aksi Cepat</h3>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <a href="{{ route('admin.posts.create') }}" class="flex flex-col items-center gap-2.5 p-4 rounded-2xl bg-slate-50 hover:bg-teal-50 text-slate-600 hover:text-teal-700 transition-colors border border-slate-100">
            <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </div>
            <span class="text-xs font-semibold text-center">Tulis Berita</span>
        </a>
        <a href="{{ route('admin.announcements.create') }}" class="flex flex-col items-center gap-2.5 p-4 rounded-2xl bg-slate-50 hover:bg-amber-50 text-slate-600 hover:text-amber-700 transition-colors border border-slate-100">
            <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
            </div>
            <span class="text-xs font-semibold text-center">Pengumuman</span>
        </a>
        <a href="{{ route('admin.galleries.create') }}" class="flex flex-col items-center gap-2.5 p-4 rounded-2xl bg-slate-50 hover:bg-purple-50 text-slate-600 hover:text-purple-700 transition-colors border border-slate-100">
            <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <span class="text-xs font-semibold text-center">Upload Foto</span>
        </a>
        <a href="{{ route('admin.officials.create') }}" class="flex flex-col items-center gap-2.5 p-4 rounded-2xl bg-slate-50 hover:bg-blue-50 text-slate-600 hover:text-blue-700 transition-colors border border-slate-100">
            <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            </div>
            <span class="text-xs font-semibold text-center">Tambah Pejabat</span>
        </a>
        <a href="{{ route('admin.services.create') }}" class="flex flex-col items-center gap-2.5 p-4 rounded-2xl bg-slate-50 hover:bg-emerald-50 text-slate-600 hover:text-emerald-700 transition-colors border border-slate-100">
            <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <span class="text-xs font-semibold text-center">Tambah Layanan</span>
        </a>
        <a href="{{ route('admin.potentials.create') }}" class="flex flex-col items-center gap-2.5 p-4 rounded-2xl bg-slate-50 hover:bg-orange-50 text-slate-600 hover:text-orange-700 transition-colors border border-slate-100">
            <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <span class="text-xs font-semibold text-center">Tambah Potensi</span>
        </a>
    </div>
</div>
@endsection
