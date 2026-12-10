@extends('admin.layouts.app')

@section('title', 'Pengaturan Website')

@section('content')
@if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3.5 rounded-2xl mb-6 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    {{-- General Settings --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="text-base font-bold text-slate-800">Informasi Umum</h3>
                <p class="text-xs text-slate-400">Pengaturan identitas &amp; deskripsi dasar website</p>
            </div>
        </div>
        <div class="p-6 space-y-5">
            @foreach($settings->get('general', collect()) as $setting)
                <div>
                    <label for="{{ $setting->key }}" class="label">{{ $setting->label ?? ucwords(str_replace('_', ' ', $setting->key)) }}</label>
                    @if($setting->type == 'textarea')
                        <textarea id="{{ $setting->key }}" name="settings[{{ $setting->key }}]" rows="3" class="input">{{ $setting->value }}</textarea>
                    @elseif($setting->type == 'image')
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                            @if($setting->value)
                                <img src="{{ asset('storage/' . $setting->value) }}" alt="{{ $setting->key }}" class="w-20 h-20 object-contain rounded-xl border border-slate-200 bg-slate-50 p-1.5">
                            @endif
                            <input type="file" id="{{ $setting->key }}" name="settings[{{ $setting->key }}]" accept="image/*"
                                   class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 border border-slate-200 rounded-xl p-1.5 cursor-pointer">
                        </div>
                    @elseif($setting->type == 'boolean')
                        <input type="hidden" name="settings[{{ $setting->key }}]" value="0">
                        <label class="inline-flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="settings[{{ $setting->key }}]" value="1" {{ $setting->value ? 'checked' : '' }}
                                   class="w-4 h-4 text-teal-600 border-slate-300 rounded focus:ring-teal-500">
                            <span class="text-sm text-slate-700 font-medium">Aktif</span>
                        </label>
                    @else
                        <input type="text" id="{{ $setting->key }}" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="input">
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- Contact Settings --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="text-base font-bold text-slate-800">Informasi Kontak</h3>
                <p class="text-xs text-slate-400">Alamat kantor desa, email, telepon, dan WhatsApp</p>
            </div>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach($settings->get('contact', collect()) as $setting)
                <div class="{{ $setting->type == 'textarea' ? 'md:col-span-2' : '' }}">
                    <label for="{{ $setting->key }}" class="label">{{ $setting->label ?? ucwords(str_replace('_', ' ', $setting->key)) }}</label>
                    @if($setting->type == 'textarea')
                        <textarea id="{{ $setting->key }}" name="settings[{{ $setting->key }}]" rows="3" class="input">{{ $setting->value }}</textarea>
                    @else
                        <input type="text" id="{{ $setting->key }}" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="input">
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- Social Media Settings --}}
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="text-base font-bold text-slate-800">Media Sosial</h3>
                <p class="text-xs text-slate-400">Tautan akun media sosial resmi desa</p>
            </div>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach($settings->get('social', collect()) as $setting)
                <div>
                    <label for="{{ $setting->key }}" class="label">{{ $setting->label ?? ucwords(str_replace('_', ' ', $setting->key)) }}</label>
                    <input type="text" id="{{ $setting->key }}" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}"
                           class="input" placeholder="https://...">
                </div>
            @endforeach
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="btn-primary px-6 py-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Simpan Pengaturan
        </button>
    </div>
</form>
@endsection
