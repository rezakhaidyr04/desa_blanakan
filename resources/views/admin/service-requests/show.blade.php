@extends('admin.layouts.app')

@section('title', 'Detail Pengajuan #' . str_pad($serviceRequest->id, 4, '0', STR_PAD_LEFT))

@section('content')
<div class="space-y-6">
    {{-- Top Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <a href="{{ route('admin.service-requests.index') }}" class="btn-secondary w-fit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Daftar Pengajuan
        </a>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.service-requests.print', $serviceRequest) }}" target="_blank" rel="noopener noreferrer"
               class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak / Preview Surat
            </a>
            @if($serviceRequest->result_file)
                <a href="{{ route('admin.service-requests.result', $serviceRequest) }}" target="_blank" rel="noopener noreferrer"
                   class="btn-secondary">
                    <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Lihat Surat Terunggah
                </a>
            @endif
        </div>
    </div>

    {{-- Summary Header Card --}}
    <div class="card">
        <div class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="text-xs font-bold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600">
                        #{{ str_pad($serviceRequest->id, 4, '0', STR_PAD_LEFT) }}
                    </span>
                    <h2 class="text-xl font-bold text-slate-800">{{ $serviceRequest->service_type_name }}</h2>
                </div>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 pt-1">
                    <span>Diajukan: <strong class="text-slate-700">{{ $serviceRequest->created_at->format('d M Y, H:i') }} WIB</strong></span>
                    @if($serviceRequest->letter_number)
                        <span>No. Surat: <strong class="text-teal-700">{{ $serviceRequest->letter_number }}</strong></span>
                    @endif
                    @if($serviceRequest->processed_at)
                        <span>Selesai: <strong class="text-emerald-700">{{ $serviceRequest->processed_at->format('d M Y, H:i') }} WIB</strong></span>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-3">
                @if($serviceRequest->status === 'pending')
                    <span class="badge badge-yellow !px-3.5 !py-1.5 !text-xs">Menunggu Verifikasi</span>
                @elseif($serviceRequest->status === 'processing')
                    <span class="badge badge-blue !px-3.5 !py-1.5 !text-xs">Sedang Diproses</span>
                @elseif($serviceRequest->status === 'completed')
                    <span class="badge badge-green !px-3.5 !py-1.5 !text-xs">Selesai / Surat Terbit</span>
                @else
                    <span class="badge badge-red !px-3.5 !py-1.5 !text-xs">Ditolak</span>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left Column: Data Pemohon & Dokumen --}}
        <div class="lg:col-span-7 min-w-0 space-y-6">
            {{-- Identitas Pemohon --}}
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Data Pemohon</h3>
                        <p class="text-xs text-slate-400">Identitas lengkap warga yang mengajukan layanan</p>
                    </div>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Nama Lengkap</p>
                        <p class="font-semibold text-slate-800 mt-1">{{ $serviceRequest->name }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">NIK</p>
                        <p class="font-mono font-semibold text-slate-800 mt-1">{{ $serviceRequest->nik }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Nomor Telepon / WA</p>
                        <div class="flex items-center gap-2 mt-1">
                            <p class="text-sm font-medium text-slate-800">{{ $serviceRequest->phone }}</p>
                            @php
                                $waNumber = preg_replace('/\D+/', '', (string) $serviceRequest->phone);
                                if (str_starts_with($waNumber, '0')) {
                                    $waNumber = '62' . substr($waNumber, 1);
                                }
                            @endphp
                            @if($waNumber)
                                <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer"
                                   class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 hover:bg-emerald-100">
                                    Chat WA
                                </a>
                            @endif
                        </div>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Email</p>
                        <p class="text-sm text-slate-700 mt-1">{{ $serviceRequest->email ?: '-' }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Alamat Lengkap</p>
                        <p class="text-sm text-slate-700 mt-1 leading-relaxed">{{ $serviceRequest->address }}</p>
                    </div>
                    @if($serviceRequest->purpose)
                        <div class="sm:col-span-2">
                            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Keperluan</p>
                            <p class="text-sm font-medium text-slate-800 mt-1">{{ ucwords(str_replace('_', ' ', $serviceRequest->purpose)) }}</p>
                        </div>
                    @endif
                    @if($serviceRequest->notes)
                        <div class="sm:col-span-2 p-4 rounded-xl bg-slate-50 border border-slate-100">
                            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Catatan Pemohon</p>
                            <p class="text-sm text-slate-700 mt-1">{{ $serviceRequest->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Dokumen Lampiran Pemohon --}}
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Dokumen Persyaratan Pemohon</h3>
                        <p class="text-xs text-slate-400">Berkas yang diunggah warga saat mengajukan</p>
                    </div>
                </div>
                <div class="p-6">
                    @php $docs = $serviceRequest->documents ?? []; @endphp
                    @if(count($docs) === 0)
                        <div class="text-center py-6 text-sm text-slate-400">
                            Tidak ada dokumen persyaratan yang dilampirkan.
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($docs as $doc)
                                @php
                                    $path = $doc['path'] ?? null;
                                    $name = $doc['name'] ?? 'Dokumen';
                                    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                                    $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp']);
                                    $docUrl = $path ? route('admin.service-requests.document', [$serviceRequest, $loop->index]) : null;
                                @endphp
                                <div class="rounded-xl border border-slate-200 overflow-hidden bg-slate-50 flex flex-col">
                                    @if($isImage && $docUrl)
                                        <a href="{{ $docUrl }}" target="_blank" rel="noopener noreferrer" class="block bg-slate-200/50">
                                            <img src="{{ $docUrl }}" alt="{{ $name }}" class="w-full h-40 object-cover hover:opacity-95 transition-opacity">
                                        </a>
                                    @endif
                                    <div class="flex items-center justify-between gap-2 px-3 py-2.5 bg-white mt-auto border-t border-slate-100">
                                        <p class="text-xs font-medium text-slate-700 truncate">{{ $name }}</p>
                                        @if($docUrl)
                                            <a href="{{ $docUrl }}" target="_blank" rel="noopener noreferrer"
                                               class="flex-shrink-0 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-teal-50 text-slate-700 hover:text-teal-700 text-xs font-semibold transition-colors">
                                                {{ $isImage ? 'Lihat' : 'Unduh' }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Column: Proses & Penerbitan Surat --}}
        <div class="lg:col-span-5 min-w-0">
            <div class="card sticky top-20">
                <div class="card-header">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Proses &amp; Penerbitan Surat</h3>
                        <p class="text-xs text-slate-400">Atur status, nomor surat, dan file hasil</p>
                    </div>
                </div>
                <form action="{{ route('admin.service-requests.update', $serviceRequest) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="status" class="label">Status Pengajuan</label>
                        <select id="status" name="status" class="input">
                            <option value="pending" {{ $serviceRequest->status === 'pending' ? 'selected' : '' }}>Menunggu</option>
                            <option value="processing" {{ $serviceRequest->status === 'processing' ? 'selected' : '' }}>Diproses</option>
                            <option value="completed" {{ $serviceRequest->status === 'completed' ? 'selected' : '' }}>Selesai (Surat Terbit)</option>
                            <option value="rejected" {{ $serviceRequest->status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                        @error('status')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="letter_number" class="label">Nomor Surat</label>
                        <input type="text" id="letter_number" name="letter_number"
                               value="{{ old('letter_number', $serviceRequest->letter_number) }}"
                               class="input"
                               placeholder="Otomatis jika dikosongkan saat Selesai">
                        <p class="text-[11px] text-slate-400 mt-1">Contoh: 470/001/DS-BLN/XII/2026</p>
                        @error('letter_number')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="result_file" class="label">Upload File Surat Jadi (Opsional)</label>
                        <input type="file" id="result_file" name="result_file" accept=".pdf,.jpg,.jpeg,.png"
                               class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 border border-slate-200 rounded-xl p-1.5 cursor-pointer">
                        <p class="text-[11px] text-slate-400 mt-1">PDF/JPG/PNG maks. 4MB. Warga dapat mengunduhnya di halaman Lacak Status.</p>
                        @error('result_file')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="admin_notes" class="label">Catatan Admin (Opsional)</label>
                        <textarea id="admin_notes" name="admin_notes" rows="4" class="input"
                                  placeholder="Contoh: Surat dapat diambil di kantor desa atau diunduh langsung...">{{ old('admin_notes', $serviceRequest->admin_notes) }}</textarea>
                        @error('admin_notes')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary w-full py-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
