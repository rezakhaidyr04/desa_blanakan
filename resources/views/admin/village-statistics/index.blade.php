@extends('admin.layouts.app')

@section('title', 'Statistik Desa')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b border-slate-200 flex items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-semibold text-slate-800">Statistik Desa (Beranda)</h3>
            <p class="text-sm text-slate-500">{{ $statistics->total() }} indikator ditemukan</p>
        </div>
        <a href="{{ route('admin.village-statistics.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Statistik
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-slate-50">
                <tr>
                    <th class="text-left px-6 py-4 text-sm font-semibold text-slate-600">Urutan</th>
                    <th class="text-left px-6 py-4 text-sm font-semibold text-slate-600">Key</th>
                    <th class="text-left px-6 py-4 text-sm font-semibold text-slate-600">Label</th>
                    <th class="text-left px-6 py-4 text-sm font-semibold text-slate-600">Nilai Tampil</th>
                    <th class="text-center px-6 py-4 text-sm font-semibold text-slate-600">Status</th>
                    <th class="text-right px-6 py-4 text-sm font-semibold text-slate-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($statistics as $stat)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $stat->sort_order }}</td>
                        <td class="px-6 py-4 text-sm font-mono text-slate-600">{{ $stat->key }}</td>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-slate-800">{{ $stat->label }}</div>
                            @if($stat->notes)
                                <div class="text-xs text-slate-500">{{ Str::limit($stat->notes, 60) }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-bold text-teal-700">{{ $stat->display_value }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($stat->is_active)
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Aktif</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-500">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.village-statistics.edit', $stat) }}" class="p-2 text-slate-600 hover:text-teal-600 hover:bg-teal-50 rounded-lg" title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('admin.village-statistics.destroy', $stat) }}" method="POST" onsubmit="return confirm('Hapus statistik ini?')">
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
                        <td colspan="6" class="px-6 py-12 text-center text-slate-500">Belum ada data statistik desa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($statistics->hasPages())
        <div class="p-6 border-t border-slate-200">{{ $statistics->links() }}</div>
    @endif
</div>
@endsection
