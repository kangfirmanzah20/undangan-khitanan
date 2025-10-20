<?php
// database/seeders/GallerySeeder.php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GallerySeeder extends Seeder
{
    public function run()
    {
        // Hapus data existing
        DB::table('galleries')->delete();

        // Data gallery dengan placeholder images
        $galleries = [
            [
                'image_path' => 'https://placehold.co/600x400/3B82F6/FFFFFF?text=Foto+Kenangan+1',
                'caption' => 'Momen Bahagia Bersama Keluarga',
                'order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image_path' => 'https://placehold.co/600x400/10B981/FFFFFF?text=Foto+Kenangan+2',
                'caption' => 'Tawa Ceria di Hari Spesial',
                'order' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image_path' => 'https://placehold.co/600x400/F59E0B/FFFFFF?text=Foto+Kenangan+3',
                'caption' => 'Kebersamaan yang Berharga',
                'order' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image_path' => 'https://placehold.co/600x400/EF4444/FFFFFF?text=Foto+Kenangan+4',
                'caption' => 'Kenangan Manis Tak Terlupakan',
                'order' => 4,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image_path' => 'https://placehold.co/600x400/8B5CF6/FFFFFF?text=Foto+Kenangan+5',
                'caption' => 'SenYum di Setiap Momen',
                'order' => 5,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'image_path' => 'https://placehold.co/600x400/06B6D4/FFFFFF?text=Foto+Kenangan+6',
                'caption' => 'Keceriaan yang Menular',
                'order' => 6,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        foreach ($galleries as $gallery) {
            Gallery::create($gallery);
        }

        $this->command->info('🎨 Gallery data created successfully!');
        $this->command->info('📸 Total photos: ' . count($galleries));
    }
}