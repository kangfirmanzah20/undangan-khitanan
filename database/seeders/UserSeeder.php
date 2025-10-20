<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Hapus data existing
        DB::table('users')->delete();

        // 🔒 CREATE ADMIN USERS - PASTIKAN PASSWORD DI-HASH
        $admins = [
            [
                'name' => 'Administrator Utama',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('123456'), // ✅ PASTIKAN Hash::make()
                'role' => 'admin',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        foreach ($admins as $admin) {
            // Debug: tampilkan data sebelum create
            $this->command->info("Creating user: " . $admin['email']);
            $this->command->info("Password hash: " . $admin['password']);
            
            User::create($admin);
        }

        $this->command->info('🔐 Admin user created!');
        $this->command->info('📧 Email: admin@gmail.com');
        $this->command->info('🔑 Password: 123456');
    }
}