<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Slider::create([
            'image' => null, // Initial image will fall back to default or static in view until edited
            'title' => 'Selamat Datang di<br>Website Resmi Kelurahan Sirindu',
            'subtitle' => 'Lingkungan Asri, Warga Berseri',
            'order_number' => 1
        ]);

        \App\Models\Slider::create([
            'image' => null,
            'title' => 'Membangun Bersama',
            'subtitle' => 'Gotong royong untuk kemajuan desa',
            'order_number' => 2
        ]);

        \App\Models\Slider::create([
            'image' => null,
            'title' => 'Pelayanan Prima',
            'subtitle' => 'Berdedikasi melayani seluruh warga',
            'order_number' => 3
        ]);
    }
}
