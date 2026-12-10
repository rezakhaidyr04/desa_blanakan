@extends('admin.layouts.app')

@section('title', 'Pengumuman & Agenda')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-semibold text-slate-800">Pengumuman &amp; Agenda Kegiatan</h3>
            <p class="text-sm text-slate-500">{{ $announcements->total() }} item ditemukan</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.announcements.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ !request('kind') ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">Semua</a>
            <a href="{{ route('admin.announcements.index', ['kind' => 'pengumuman']) }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request('kind') === 'pengumuman' ? 'bg-teal-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">Pengumuman</a>
            <a href="{{ route('admin.announcements.index', ['kind' => 'agenda']) }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request('kind') === 'agenda' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">Agenda</a>
            <a href="{{ route('admin.announcements.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="text-left px-6 py-4 text-sm font-semibold text-slate-600">Judul</th>
                    <th class="text-left px-6 py-4 text-sm font-semibold text-slate-600">Jenis</th>
                    <th class="text-left px-6 py-4 text-sm font-semibold text-slate-600">Jadwal / Lokasi</th>
                    <th class="text-center px-6 py-4 text-sm font-semibold text-slate-600">Status</th>
                    <th class="text-right px-6 py-4 text-sm font-semibold text-slate-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($announcements as $item)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($item->display_image)
                                    <img src="{{ $item->display_image }}" alt="{{ $item->title }}" class="w-12 h-12 object-cover rounded-lg flex-shrink-0">
                                @endif
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h4 class="font-semibold text-slate-800">{{ Str::limit($item->title, 50) }}</h4>
                                        @if($item->is_pinned)
                                            <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Penting</span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-slate-500">{{ Str::limit($item->excerpt ?? strip_tags($item->content), 60) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($item->kind === 'agenda')
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Agenda</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-teal-100 text-teal-800">Pengumuman</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            <div>{{ $item->event_at ? $item->event_at->format('d M Y, H:i') : '-' }}</div>
                            @if($item->location)
                                <div class="text-xs text-slate-500">{{ $item->location }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($item->is_active)
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Aktif</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-500">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.announcements.edit', $item) }}" class="p-2 text-slate-600 hover:text-teal-600 hover:bg-teal-50 rounded-lg" title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('admin.announcements.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-600 hover:text-red-600 hover:bg-red-50 rounded-lg" title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-500">Belum ada pengumuman atau agenda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($announcements->hasPages())
        <div class="p-6 border-t border-slate-200">
            {{ $announcements->links() }}
        </div>
    @endif
</div>
@endsection
