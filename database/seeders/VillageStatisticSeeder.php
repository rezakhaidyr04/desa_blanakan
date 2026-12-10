<?php

namespace Database\Seeders;

use App\Models\VillageStatistic;
use Illuminate\Database\Seeder;

class VillageStatisticSeeder extends Seeder
{
    public function run(): void
    {
        $stats = [
            [
                'key' => 'dusun',
                'label' => 'Dusun',
                'value' => '3',
                'unit' => null,
                'notes' => 'Jumlah wilayah dusun di Desa Blanakan.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'key' => 'penduduk',
                'label' => 'Penduduk',
                'value' => '12.847',
                'unit' => '+',
                'notes' => 'Estimasi jumlah penduduk Desa Blanakan.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'key' => 'rtrw',
                'label' => 'RT/RW',
                'value' => '56',
                'unit' => null,
                'notes' => 'Total Rukun Tetangga dan Rukun Warga aktif.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'key' => 'layanan_digital',
                'label' => 'Layanan Digital',
                'value' => '24',
                'unit' => 'j',
                'notes' => 'Akses pengajuan dan pelacakan layanan online.',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($stats as $stat) {
            VillageStatistic::updateOrCreate(['key' => $stat['key']], $stat);
        }
    }
}
