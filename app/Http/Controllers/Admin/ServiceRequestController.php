<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = ServiceRequest::query()->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('service_type')) {
            $query->where('service_type', $request->string('service_type'));
        }

        if ($request->filled('q')) {
            $q = trim((string) $request->input('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('nik', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            });
        }

        $requests = $query->paginate(15)->withQueryString();

        $counts = [
            'all' => ServiceRequest::count(),
            'pending' => ServiceRequest::where('status', 'pending')->count(),
            'processing' => ServiceRequest::where('status', 'processing')->count(),
            'completed' => ServiceRequest::where('status', 'completed')->count(),
            'rejected' => ServiceRequest::where('status', 'rejected')->count(),
        ];

        $serviceTypes = ServiceRequest::SERVICE_TYPES;

        return view('admin.service-requests.index', compact('requests', 'counts', 'serviceTypes'));
    }

    public function show(ServiceRequest $serviceRequest)
    {
        return view('admin.service-requests.show', compact('serviceRequest'));
    }

    public function downloadDocument(ServiceRequest $serviceRequest, int $index)
    {
        $docs = $serviceRequest->documents ?? [];
        if (! isset($docs[$index]['path'])) {
            abort(404);
        }

        $path = $docs[$index]['path'];
        $name = $docs[$index]['name'] ?? basename($path);

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)) {
                    return Storage::disk($disk)->response($path, $name);
                }

                return Storage::disk($disk)->download($path, $name);
            }
        }

        abort(404);
    }

    public function update(Request $request, ServiceRequest $serviceRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,completed,rejected',
            'letter_number' => 'nullable|string|max:100',
            'result_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        $serviceRequest->status = $validated['status'];
        $serviceRequest->admin_notes = $validated['admin_notes'] ?? null;

        $letterNumber = trim((string) ($validated['letter_number'] ?? ''));
        if ($validated['status'] === 'completed') {
            $serviceRequest->processed_at = $serviceRequest->processed_at ?? now();
            if ($letterNumber === '' && empty($serviceRequest->letter_number)) {
                $romanMonths = [1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
                $romanMonth = $romanMonths[(int) now()->format('n')] ?? now()->format('m');
                $letterNumber = sprintf('470/%03d/DS-BLN/%s/%s', $serviceRequest->id, $romanMonth, now()->format('Y'));
            }
            if ($letterNumber !== '') {
                $serviceRequest->letter_number = $letterNumber;
            }
        } else {
            $serviceRequest->processed_at = null;
            if ($letterNumber !== '') {
                $serviceRequest->letter_number = $letterNumber;
            }
        }

        if ($request->hasFile('result_file')) {
            if ($serviceRequest->result_file && Storage::disk('local')->exists($serviceRequest->result_file)) {
                Storage::disk('local')->delete($serviceRequest->result_file);
            }
            $serviceRequest->result_file = $request->file('result_file')->store('service-results', 'local');
        }

        $serviceRequest->save();

        return redirect()->route('admin.service-requests.show', $serviceRequest)
            ->with('success', 'Pengajuan layanan berhasil diperbarui.');
    }

    public function downloadResult(ServiceRequest $serviceRequest)
    {
        if (! $serviceRequest->result_file || ! Storage::disk('local')->exists($serviceRequest->result_file)) {
            abort(404);
        }

        $ext = strtolower(pathinfo($serviceRequest->result_file, PATHINFO_EXTENSION));
        $filename = 'Surat-' . $serviceRequest->id . '.' . $ext;

        if (in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'], true)) {
            return Storage::disk('local')->response($serviceRequest->result_file, $filename);
        }

        return Storage::disk('local')->download($serviceRequest->result_file, $filename);
    }

    public function print(ServiceRequest $serviceRequest)
    {
        $headOfficial = \App\Models\Official::where('is_active', true)
            ->where('position', 'like', '%Kepala Desa%')
            ->first();

        return view('admin.service-requests.print', compact('serviceRequest', 'headOfficial'));
    }
}
