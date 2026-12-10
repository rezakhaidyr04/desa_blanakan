<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;

class ServiceRequestController extends Controller
{
    public function create($slug)
    {
        $slugToTypeMap = ServiceRequest::SLUG_TO_TYPE;

        $serviceTypes = [
            'ektp' => [
                'title' => 'Pembuatan e-KTP',
                'requirements' => [
                    'Fotokopi Kartu Keluarga (KK)',
                    'Surat Pengantar RT/RW',
                    'Berusia 17 tahun ke atas'
                ]
            ],
            'kk' => [
                'title' => 'Kartu Keluarga (KK)',
                'requirements' => [
                    'Surat Pengantar RT/RW',
                    'KK Lama (jika pembaruan)',
                    'Buku Nikah / Akta Cerai'
                ]
            ],
            'akta' => [
                'title' => 'Akta Kelahiran',
                'requirements' => [
                    'Surat Keterangan Lahir (Bidan/RS)',
                    'Fotokopi KK & KTP Orang Tua',
                    'Buku Nikah Orang Tua'
                ]
            ],
            'skck' => [
                'title' => 'Surat Keterangan Catatan Kepolisian (SKCK)',
                'requirements' => [
                    'Fotokopi KTP',
                    'Fotokopi Kartu Keluarga',
                    'Pas Foto 4x6 (2 lembar)',
                    'Surat Pengantar RT/RW'
                ]
            ],
            'surat-pengantar' => [
                'title' => 'Surat Pengantar',
                'requirements' => [
                    'KTP asli',
                    'Kartu Keluarga',
                    'Menjelaskan keperluan surat'
                ]
            ],
            'sktm' => [
                'title' => 'Surat Keterangan Tidak Mampu',
                'requirements' => [
                    'KTP dan KK',
                    'Surat pengantar dari RT/RW',
                    'Dokumen pendukung kondisi ekonomi'
                ]
            ],
        ];

        if (isset($slugToTypeMap[$slug])) {
            $type = $slugToTypeMap[$slug];

            return view('layanan-form', [
                'type' => $type,
                'service' => $serviceTypes[$type],
            ]);
        }

        $dynamicService = Service::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $requirements = array_values(array_filter(array_map(
            fn ($line) => ltrim(trim($line), '0123456789. '),
            explode("\n", (string) ($dynamicService->requirements ?? ''))
        )));

        return view('layanan-form', [
            'type' => $dynamicService->slug,
            'service' => [
                'title' => $dynamicService->name,
                'requirements' => $requirements ?: ['KTP dan Kartu Keluarga'],
            ],
        ]);
    }

    public function store(Request $request)
    {
        $allowedTypes = array_unique(array_merge(
            array_keys(ServiceRequest::SERVICE_TYPES),
            Service::where('is_active', true)->pluck('slug')->all()
        ));

        $validated = $request->validate([
            'service_type' => ['required', 'string', Rule::in($allowedTypes)],
            'name' => 'required|string|max:255',
            'nik' => 'required|string|size:16|regex:/^[0-9]{16}$/',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string|min:10|max:1000',
            'purpose' => 'required_if:service_type,skck|nullable|string|max:255',
            'notes' => 'nullable|string|max:2000',
            'documents' => 'nullable|array|max:5',
            'documents.*' => 'file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'service_type.in' => 'Jenis layanan yang dipilih tidak valid.',
            'name.required' => 'Nama lengkap wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.size' => 'NIK harus tepat 16 digit.',
            'nik.regex' => 'NIK hanya boleh berisi angka (16 digit).',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'address.min' => 'Alamat terlalu singkat, harap isi alamat lengkap.',
            'purpose.required_if' => 'Keperluan SKCK wajib dipilih.',
            'documents.max' => 'Maksimal 5 file dokumen yang dapat diunggah.',
            'documents.*.mimes' => 'Format dokumen tidak valid. Gunakan PDF, JPG, atau PNG.',
            'documents.*.max' => 'Ukuran file terlalu besar. Maksimal 2MB per file.',
        ]);

        $documents = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                // Store sensitive identity documents on private local disk, never public webroot
                $path = $file->store('service-requests', 'local');
                $documents[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                ];
            }
        }

        $validated['documents'] = $documents;
        $validated['status'] = 'processing';

        $serviceRequest = ServiceRequest::create($validated);

        return redirect()->to(
            URL::temporarySignedRoute('layanan.success', now()->addHours(24), [
                'serviceRequest' => $serviceRequest->id,
            ])
        );
    }

    public function success(ServiceRequest $serviceRequest)
    {
        return view('layanan-success', compact('serviceRequest'));
    }

    public function track()
    {
        return view('layanan-track');
    }

    public function checkStatus(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|string|size:16|regex:/^[0-9]{16}$/',
            'phone_last4' => 'required|string|size:4|regex:/^[0-9]{4}$/',
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.size' => 'NIK harus tepat 16 digit.',
            'nik.regex' => 'NIK hanya boleh berisi angka (16 digit).',
            'phone_last4.required' => '4 digit terakhir nomor telepon wajib diisi.',
            'phone_last4.size' => 'Masukkan tepat 4 digit terakhir nomor telepon.',
            'phone_last4.regex' => '4 digit terakhir nomor telepon harus berupa angka.',
        ]);

        $requests = ServiceRequest::where('nik', $validated['nik'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->filter(function (ServiceRequest $item) use ($validated) {
                $digits = preg_replace('/\D+/', '', (string) $item->phone);

                return strlen($digits) >= 4 && substr($digits, -4) === $validated['phone_last4'];
            })
            ->values();

        return view('layanan-status', compact('requests'));
    }

    public function downloadResult(ServiceRequest $serviceRequest)
    {
        if ($serviceRequest->status !== 'completed' || ! $serviceRequest->result_file) {
            abort(404);
        }

        if (! \Illuminate\Support\Facades\Storage::disk('local')->exists($serviceRequest->result_file)) {
            abort(404);
        }

        $ext = strtolower(pathinfo($serviceRequest->result_file, PATHINFO_EXTENSION));
        $filename = 'Surat-' . $serviceRequest->id . '.' . $ext;

        return \Illuminate\Support\Facades\Storage::disk('local')->download($serviceRequest->result_file, $filename);
    }

    public function print(ServiceRequest $serviceRequest)
    {
        if ($serviceRequest->status !== 'completed') {
            abort(404);
        }

        $headOfficial = \App\Models\Official::where('is_active', true)
            ->where('position', 'like', '%Kepala Desa%')
            ->first();

        return view('admin.service-requests.print', compact('serviceRequest', 'headOfficial'));
    }
}
