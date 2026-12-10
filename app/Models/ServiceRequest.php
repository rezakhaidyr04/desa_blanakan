<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    use HasFactory;

    public const SERVICE_TYPES = [
        'ektp' => 'Pembuatan e-KTP',
        'kk' => 'Kartu Keluarga (KK)',
        'akta' => 'Akta Kelahiran',
        'skck' => 'Surat Keterangan Catatan Kepolisian (SKCK)',
        'surat-pengantar' => 'Surat Pengantar',
        'sktm' => 'Surat Keterangan Tidak Mampu (SKTM)',
    ];

    public const SLUG_TO_TYPE = [
        'pembuatan-ektp' => 'ektp',
        'kartu-keluarga' => 'kk',
        'akta-kelahiran' => 'akta',
        'surat-keterangan-catatan-kepolisian' => 'skck',
        'surat-pengantar' => 'surat-pengantar',
        'surat-keterangan-tidak-mampu' => 'sktm',
    ];

    protected $fillable = [
        'service_type',
        'name',
        'nik',
        'phone',
        'email',
        'address',
        'purpose',
        'documents',
        'notes',
        'status',
        'letter_number',
        'result_file',
        'admin_notes',
        'processed_at',
    ];

    protected $casts = [
        'documents' => 'array',
        'processed_at' => 'datetime',
    ];

    public function getServiceTypeNameAttribute(): string
    {
        if (isset(self::SERVICE_TYPES[$this->service_type])) {
            return self::SERVICE_TYPES[$this->service_type];
        }

        $serviceName = Service::where('slug', $this->service_type)->value('name');

        return $serviceName ?: ucwords(str_replace(['-', '_'], ' ', (string) $this->service_type));
    }

    public function getMaskedPhoneAttribute(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone);
        if (strlen($digits) <= 4) {
            return str_repeat('*', strlen($digits));
        }

        return substr($digits, 0, 3) . str_repeat('*', max(strlen($digits) - 6, 3)) . substr($digits, -3);
    }

    public function getMaskedEmailAttribute(): ?string
    {
        if (! $this->email || ! str_contains($this->email, '@')) {
            return null;
        }

        [$local, $domain] = explode('@', $this->email, 2);
        $prefix = substr($local, 0, min(2, strlen($local)));

        return $prefix . str_repeat('*', max(strlen($local) - strlen($prefix), 3)) . '@' . $domain;
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => '<span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Menunggu</span>',
            'processing' => '<span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Diproses</span>',
            'completed' => '<span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Selesai</span>',
            'rejected' => '<span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Ditolak</span>',
        ];

        return $badges[$this->status] ?? $this->status;
    }
}
