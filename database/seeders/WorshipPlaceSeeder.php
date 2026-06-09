<?php

namespace Database\Seeders;

use App\Models\WorshipPlace;
use Illuminate\Database\Seeder;

class WorshipPlaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $places = [
            [
                'name' => 'Masjid Al-Ikhlas USU',
                'category' => 'Masjid',
                'address' => 'Jl. Universitas No.9, Padang Bulan, Kec. Medan Baru, Kota Medan',
                'latitude' => 3.5687,
                'longitude' => 98.6572,
                'description' => 'Masjid kampus yang terletak di dalam area Universitas Sumatera Utara',
                'contact' => '061-8213737',
                'operational_hours' => 'Setiap hari, 24 jam',
                'is_active' => true,
                'created_by' => 1,
            ],
            [
                'name' => 'Masjid Raya Al-Mashun',
                'category' => 'Masjid',
                'address' => 'Jl. SM. Raja, Aur, Kec. Medan Maimun, Kota Medan',
                'latitude' => 3.5752,
                'longitude' => 98.6834,
                'description' => 'Masjid bersejarah peninggalan Kesultanan Deli',
                'contact' => '061-4571234',
                'operational_hours' => 'Setiap hari, 24 jam',
                'is_active' => true,
                'created_by' => 1,
            ],
            [
                'name' => 'Gereja HKBP Jalan Diponegoro',
                'category' => 'Gereja',
                'address' => 'Jl. Diponegoro No.54, Madras Hulu, Kec. Medan Polonia, Kota Medan',
                'latitude' => 3.5842,
                'longitude' => 98.6703,
                'description' => 'Gereja Kristen Protestan yang melayani jemaat di area Medan',
                'contact' => '061-4514567',
                'operational_hours' => 'Minggu: 08.00-12.00 WIB',
                'is_active' => true,
                'created_by' => 1,
            ],
            [
                'name' => 'Vihara Gunung Timur',
                'category' => 'Vihara',
                'address' => 'Jl. Hang Tuah No.126, Madras Hulu, Kec. Medan Polonia, Kota Medan',
                'latitude' => 3.5823,
                'longitude' => 98.6721,
                'description' => 'Vihara Buddha yang sudah berdiri sejak lama di Medan',
                'contact' => '061-4528901',
                'operational_hours' => 'Setiap hari: 06.00-18.00 WIB',
                'is_active' => true,
                'created_by' => 1,
            ],
            [
                'name' => 'Kuil Shri Mariamman',
                'category' => 'Pura',
                'address' => 'Jl. Teuku Umar No.16, Sei Rengas Permata, Kec. Medan Area, Kota Medan',
                'latitude' => 3.5789,
                'longitude' => 98.6685,
                'description' => 'Kuil Hindu tertua di Medan yang dibangun tahun 1884',
                'contact' => '061-4569234',
                'operational_hours' => 'Setiap hari: 06.00-19.00 WIB',
                'is_active' => true,
                'created_by' => 1,
            ],
            [
                'name' => 'Masjid Azizi',
                'category' => 'Masjid',
                'address' => 'Jl. Mesjid, Sei Rengas Permata, Kec. Medan Area, Kota Medan',
                'latitude' => 3.5734,
                'longitude' => 98.6701,
                'description' => 'Masjid dengan arsitektur klasik di pusat kota Medan',
                'contact' => '061-4523456',
                'operational_hours' => 'Setiap hari, 24 jam',
                'is_active' => true,
                'created_by' => 1,
            ],
            [
                'name' => 'Gereja Katolik Santo Petrus',
                'category' => 'Gereja',
                'address' => 'Jl. Kapten Muslim No.2, Petisah Tengah, Kec. Medan Petisah, Kota Medan',
                'latitude' => 3.5812,
                'longitude' => 98.6645,
                'description' => 'Gereja Katolik yang melayani umat di area Medan',
                'contact' => '061-4567890',
                'operational_hours' => 'Minggu: 06.00-19.00 WIB',
                'is_active' => true,
                'created_by' => 1,
            ],
            [
                'name' => 'Klenteng Tian Kong Kong',
                'category' => 'Klenteng',
                'address' => 'Jl. Cirebon, Sei Rengas II, Kec. Medan Area, Kota Medan',
                'latitude' => 3.5756,
                'longitude' => 98.6712,
                'description' => 'Klenteng yang menjadi tempat ibadah umat Konghucu',
                'contact' => '061-4534567',
                'operational_hours' => 'Setiap hari: 07.00-17.00 WIB',
                'is_active' => true,
                'created_by' => 1,
            ],
        ];

        foreach ($places as $place) {
            WorshipPlace::create($place);
        }
    }
}
