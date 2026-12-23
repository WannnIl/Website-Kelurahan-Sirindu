<?php

namespace Database\Seeders;

use App\Models\Lingkungan;
use Illuminate\Database\Seeder;

class LingkunganSeeder extends Seeder
{
    /**
     * Seed the 5 lingkungan records for Kelurahan Sirindu.
     */
    public function run(): void
    {
        $items = [
            [
                'name' => 'Lingkungan I (Sirindu)',
                'population' => '469 Jiwa',
                'area_size' => '46.02 Ha',
                'livelihood' => 'Petani, Nelayan, Pedagang',
                'description' => 'Lingkungan Sirindu merupakan pusat aktivitas ekonomi tradisional di Kelurahan Sirindu dengan adanya pasar desa.',
            ],
            [
                'name' => 'Lingkungan II (Salewang)',
                'population' => '315 Jiwa',
                'area_size' => '63.03 Ha',
                'livelihood' => 'Nelayan, Petani, PNS',
                'description' => 'Lingkungan Salewang adalah area pemukiman padat penduduk yang sebagian besar warganya bekerja di sektor formal.',
            ],
            [
                'name' => 'Lingkungan III (Parappe)',
                'population' => '351 Jiwa',
                'area_size' => '74.20 Ha',
                'livelihood' => 'Nelayan, Peternak',
                'description' => 'Berada di dekat sumber air, Lingkungan Parappe terkenal dengan kerajinan tangan dan hasil perikanan darat.',
            ],
            [
                'name' => 'Lingkungan IV (Ambawe)',
                'population' => '215 Jiwa',
                'area_size' => '31.70 Ha',
                'livelihood' => 'Petani, Nelayan, Peternak, PNS',
                'description' => 'Daerah perluasan baru yang sedang berkembang pesat dengan munculnya banyak UMKM lokal.',
            ],
            [
                'name' => 'Lingkungan V (Udzung)',
                'population' => '469 Jiwa',
                'area_size' => '36.97 Ha',
                'livelihood' => 'Petani, Peternak, PNS',
                'description' => 'Lingkungan yang tenang dan asri, sering menjadi percontohan untuk program penghijauan dan kebersihan desa.',
            ],
        ];

        foreach ($items as $item) {
            Lingkungan::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}
