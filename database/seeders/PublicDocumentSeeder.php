<?php

namespace Database\Seeders;

use App\Models\PublicDocument;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PublicDocumentSeeder extends Seeder
{
    public function run(): void
    {
        $documents = [
            [
                'title' => 'Formulir Surat Pengantar RT/RW',
                'slug' => 'formulir-surat-pengantar-rt-rw',
                'category' => 'Formulir Layanan',
                'description' => 'Template formulir pengantar dari RT/RW untuk pengurusan administrasi kependudukan di kantor desa.',
                'file_path' => 'public-documents/formulir-surat-pengantar-rt-rw.pdf',
                'file_name' => 'formulir-surat-pengantar-rt-rw.pdf',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Ringkasan APBDes Desa Blanakan',
                'slug' => 'ringkasan-apbdes-desa-blanakan',
                'category' => 'Transparansi Keuangan',
                'description' => 'Dokumen ringkasan Anggaran Pendapatan dan Belanja Desa yang dapat diunduh masyarakat.',
                'file_path' => 'public-documents/ringkasan-apbdes-desa-blanakan.pdf',
                'file_name' => 'ringkasan-apbdes-desa-blanakan.pdf',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Panduan Pengajuan Layanan Online Warga',
                'slug' => 'panduan-pengajuan-layanan-online',
                'category' => 'Panduan',
                'description' => 'Petunjuk lengkap pengisian formulir layanan online dan cara melacak status pengajuan.',
                'file_path' => 'public-documents/panduan-layanan-online.pdf',
                'file_name' => 'panduan-layanan-online.pdf',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        $minimalPdf = "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n";

        foreach ($documents as $doc) {
            if (! Storage::disk('public')->exists($doc['file_path'])) {
                Storage::disk('public')->put($doc['file_path'], $minimalPdf);
            }

            PublicDocument::updateOrCreate(['slug' => $doc['slug']], $doc);
        }
    }
}
