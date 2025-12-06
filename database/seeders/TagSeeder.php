<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            'Gowa',
            'Makassar',
            'Sulawesi Selatan',
            'Pemerintah Daerah',
            'DPRD',
            'Bupati',
            'Pembangunan',
            'Infrastruktur',
            'Pariwisata',
            'UMKM',
            'Pertanian',
            'Perikanan',
            'Industri',
            'Investasi',
            'Adat Istiadat',
            'Festival',
            'Seni Budaya',
            'Bahasa Makassar',
            'Sepak Bola',
            'Bulu Tangkis',
            'Atletik',
            'Prestasi',
            'Sekolah',
            'Universitas',
            'Beasiswa',
            'Kurikulum',
            'Rumah Sakit',
            'Puskesmas',
            'Vaksinasi',
            'Pandemi',
            'Digitalisasi',
            'Internet',
            'Aplikasi',
            'Smart City',
            'Lingkungan Hidup',
            'Sampah',
            'Hutan',
            'Konservasi',
        ];

        foreach ($tags as $tagName) {
            Tag::create([
                'name' => $tagName,
                'slug' => \Illuminate\Support\Str::slug($tagName),
            ]);
        }
    }
}
