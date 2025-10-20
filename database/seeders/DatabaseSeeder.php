<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserSeeder::class,
            GallerySeeder::class, // ✅ TAMBAHKAN INI
            // InvitationLinkSeeder::class, // Optional jika ada
        ]);
    }
}