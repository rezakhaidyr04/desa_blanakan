@extends('admin.layouts.app')

@section('title', 'Edit Statistik Desa')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('admin.village-statistics.index') }}" class="text-slate-600 hover:text-slate-800 flex items-center gap-2 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar Statistik
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b border-slate-200">
            <h3 class="text-lg font-semibold text-slate-800">Edit Statistik Desa</h3>
        </div>
        <form action="{{ route('admin.village-statistics.update', $villageStatistic) }}" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            @include('admin.village-statistics._form')
            <div class="flex items-center gap-4 pt-4 border-t border-slate-200">
                <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-medium px-6 py-3 rounded-lg">Update</button>
                <a href="{{ route('admin.village-statistics.index') }}" class="text-slate-600 hover:text-slate-800 font-medium px-6 py-3">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
