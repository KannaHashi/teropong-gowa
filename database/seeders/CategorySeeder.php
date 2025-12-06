<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Politik',
                'slug' => 'politik',
                'description' => 'Berita politik dan pemerintahan di Kabupaten Gowa',
                'color' => '#DC2626',
                'icon' => 'politics',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Ekonomi',
                'slug' => 'ekonomi',
                'description' => 'Perkembangan ekonomi dan bisnis di Gowa',
                'color' => '#059669',
                'icon' => 'economy',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Budaya',
                'slug' => 'budaya',
                'description' => 'Kebudayaan dan tradisi masyarakat Gowa',
                'color' => '#7C3AED',
                'icon' => 'culture',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Olahraga',
                'slug' => 'olahraga',
                'description' => 'Berita olahraga dan prestasi atlet Gowa',
                'color' => '#2563EB',
                'icon' => 'sports',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Pendidikan',
                'slug' => 'pendidikan',
                'description' => 'Perkembangan dunia pendidikan di Gowa',
                'color' => '#EA580C',
                'icon' => 'education',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Kesehatan',
                'slug' => 'kesehatan',
                'description' => 'Informasi kesehatan dan layanan medis',
                'color' => '#0891B2',
                'icon' => 'health',
                'order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Teknologi',
                'slug' => 'teknologi',
                'description' => 'Perkembangan teknologi dan digitalisasi',
                'color' => '#7C2D12',
                'icon' => 'technology',
                'order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'Lingkungan',
                'slug' => 'lingkungan',
                'description' => 'Isu lingkungan dan konservasi alam',
                'color' => '#166534',
                'icon' => 'environment',
                'order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
