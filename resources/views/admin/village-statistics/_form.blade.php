@php $s = $villageStatistic ?? null; @endphp

@if($errors->any())
    <div class="p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
        <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">Key (unik) <span class="text-red-500">*</span></label>
        <input type="text" name="key" value="{{ old('key', $s?->key) }}" placeholder="Contoh: penduduk, dusun, rtrw" required
            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
        <p class="text-xs text-slate-500 mt-1">Gunakan huruf, angka, strip (-), atau garis bawah (_).</p>
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">Label <span class="text-red-500">*</span></label>
        <input type="text" name="label" value="{{ old('label', $s?->label) }}" placeholder="Contoh: Penduduk" required
            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">Nilai <span class="text-red-500">*</span></label>
        <input type="text" name="value" value="{{ old('value', $s?->value) }}" placeholder="Contoh: 12.847" required
            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">Satuan / Akhiran (Opsional)</label>
        <input type="text" name="unit" value="{{ old('unit', $s?->unit) }}" placeholder="Contoh: +, Ha, j"
            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-2">Catatan (Opsional)</label>
    <textarea name="notes" rows="2" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">{{ old('notes', $s?->notes) }}</textarea>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-end">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">Urutan</label>
        <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $s?->sort_order ?? 0) }}"
            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
    </div>
    <label class="flex items-center gap-2 pb-2 cursor-pointer">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $s?->is_active ?? true) ? 'checked' : '' }}
            class="w-4 h-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500">
        <span class="text-sm font-medium text-slate-700">Aktif (Tampilkan di Beranda)</span>
    </label>
</div>
