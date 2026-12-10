@php $d = $publicDocument ?? null; @endphp

@if($errors->any())
    <div class="p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
        <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">Judul Dokumen <span class="text-red-500">*</span></label>
        <input type="text" name="title" value="{{ old('title', $d?->title) }}" required
            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">Kategori</label>
        <input type="text" name="category" value="{{ old('category', $d?->category) }}" placeholder="Contoh: Formulir Layanan, APBDes"
            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-2">Deskripsi</label>
    <textarea name="description" rows="3" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">{{ old('description', $d?->description) }}</textarea>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">
            File Dokumen @if(!$d)<span class="text-red-500">*</span>@endif
        </label>
        @if($d?->file_path)
            <p class="text-xs text-slate-500 mb-2">File saat ini: <strong>{{ $d->download_label }}</strong></p>
        @endif
        <input type="file" name="file" {{ $d ? '' : 'required' }} accept=".pdf,.doc,.docx,.xls,.xlsx,.zip"
            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg">
        <p class="text-xs text-slate-500 mt-1">Format: PDF, DOC, DOCX, XLS, XLSX, ZIP. Maksimal 10MB.</p>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">Nama File Unduhan (Opsional)</label>
        <input type="text" name="file_name" value="{{ old('file_name', $d?->file_name) }}" placeholder="Otomatis dari file jika dikosongkan"
            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-end">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">Urutan</label>
        <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $d?->sort_order ?? 0) }}"
            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
    </div>
    <label class="flex items-center gap-2 pb-2 cursor-pointer">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $d?->is_active ?? true) ? 'checked' : '' }}
            class="w-4 h-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500">
        <span class="text-sm font-medium text-slate-700">Aktif (Tampilkan &amp; Izinkan Unduh)</span>
    </label>
</div>
