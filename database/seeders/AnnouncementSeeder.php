<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'kind' => 'pengumuman',
                'title' => 'Jadwal Pelayanan Administrasi Selama Bulan Berjalan',
                'slug' => 'jadwal-pelayanan-administrasi-desa',
                'excerpt' => 'Pelayanan surat menyurat di Kantor Desa Blanakan dibuka Senin–Kamis pukul 08.00–15.00 WIB dan Jumat 08.00–11.00 WIB.',
                'content' => "Warga Desa Blanakan dapat mengurus berbagai dokumen kependudukan dan surat pengantar di Kantor Desa sesuai jam kerja resmi. Untuk pengajuan online, silakan gunakan menu Layanan dan pantau progres menggunakan NIK serta 4 digit terakhir nomor telepon.",
                'author' => 'Pemerintah Desa Blanakan',
                'is_pinned' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'kind' => 'pengumuman',
                'title' => 'Pendataan Ulang Penerima Bantuan Sosial Desa',
                'slug' => 'pendataan-ulang-penerima-bansos',
                'excerpt' => 'Dimohon kepada Ketua RT/RW untuk menyerahkan pembaruan data keluarga prasejahtera paling lambat akhir bulan ini.',
                'content' => "Dalam rangka memastikan ketepatan sasaran penyaluran bantuan sosial, Pemerintah Desa Blanakan melaksanakan verifikasi dan validasi data penerima manfaat bersama perangkat dusun dan RT/RW setempat.",
                'author' => 'Kaur Kesejahteraan',
                'is_pinned' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'kind' => 'agenda',
                'title' => 'Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes)',
                'slug' => 'musrenbangdes-desa-blanakan',
                'excerpt' => 'Pembahasan prioritas program pembangunan infrastruktur pesisir dan pemberdayaan nelayan.',
                'content' => "Mengundang perwakilan BPD, tokoh masyarakat, kelompok tani/nelayan, dan karang taruna untuk hadir dalam Musrenbangdes tahunan guna menyepakati rencana kerja pembangunan desa.",
                'event_at' => now()->addDays(7)->setTime(9, 0),
                'location' => 'Aula Kantor Desa Blanakan',
                'author' => 'Sekretaris Desa',
                'is_pinned' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'kind' => 'agenda',
                'title' => 'Kerja Bakti Bersih Pesisir & Saluran Drainase',
                'slug' => 'kerja-bakti-bersih-pesisir',
                'excerpt' => 'Gerakan gotong royong warga membersihkan area TPI dan saluran air menjelang musim hujan.',
                'content' => "Seluruh warga diharapkan berpartisipasi membawa peralatan kebersihan masing-masing untuk menjaga kebersihan lingkungan pesisir dan mencegah genangan.",
                'event_at' => now()->addDays(14)->setTime(7, 0),
                'location' => 'Area TPI & Jalan Utama Desa Blanakan',
                'author' => 'Kasi Pemerintahan',
                'is_pinned' => false,
                'is_active' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($items as $item) {
            Announcement::updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
