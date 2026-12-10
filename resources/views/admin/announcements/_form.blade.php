@php $a = $announcement ?? null; @endphp

@if($errors->any())
    <div class="p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
        <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">Jenis <span class="text-red-500">*</span></label>
        <select name="kind" required class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
            <option value="pengumuman" {{ old('kind', $a?->kind ?? 'pengumuman') === 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
            <option value="agenda" {{ old('kind', $a?->kind) === 'agenda' ? 'selected' : '' }}>Agenda Kegiatan</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">Penulis</label>
        <input type="text" name="author" value="{{ old('author', $a?->author ?? auth()->user()?->name) }}"
            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-2">Judul <span class="text-red-500">*</span></label>
    <input type="text" name="title" value="{{ old('title', $a?->title) }}" required
        class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-2">Ringkasan</label>
    <textarea name="excerpt" rows="2" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">{{ old('excerpt', $a?->excerpt) }}</textarea>
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-2">Isi Lengkap <span class="text-red-500">*</span></label>
    <textarea name="content" rows="6" required class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">{{ old('content', $a?->content) }}</textarea>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal &amp; Waktu Kegiatan (untuk Agenda)</label>
        <input type="datetime-local" name="event_at" value="{{ old('event_at', $a?->event_at?->format('Y-m-d\TH:i')) }}"
            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">Lokasi</label>
        <input type="text" name="location" value="{{ old('location', $a?->location) }}" placeholder="Contoh: Balai Desa Blanakan"
            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-2">Gambar (Opsional)</label>
    @if($a?->display_image)
        <img src="{{ $a->display_image }}" alt="{{ $a->title }}" class="w-32 h-24 object-cover rounded-lg mb-3">
    @endif
    <input type="file" name="image" accept="image/*" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg">
    <p class="text-xs text-slate-500 mt-1">Format: JPG, PNG, WEBP. Maksimal 2MB.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-5 items-end">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">Urutan</label>
        <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $a?->sort_order ?? 0) }}"
            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
    </div>
    <label class="flex items-center gap-2 pb-2 cursor-pointer">
        <input type="checkbox" name="is_pinned" value="1" {{ old('is_pinned', $a?->is_pinned ?? false) ? 'checked' : '' }}
            class="w-4 h-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500">
        <span class="text-sm font-medium text-slate-700">Sematkan (Penting/Prioritas)</span>
    </label>
    <label class="flex items-center gap-2 pb-2 cursor-pointer">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $a?->is_active ?? true) ? 'checked' : '' }}
            class="w-4 h-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500">
        <span class="text-sm font-medium text-slate-700">Aktif (Tampilkan ke Publik)</span>
    </label>
</div>
