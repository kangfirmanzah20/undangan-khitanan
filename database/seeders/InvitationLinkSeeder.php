<?php
// database/seeders/InvitationLinkSeeder.php

namespace Database\Seeders;

use App\Models\InvitationLink;
use Illuminate\Database\Seeder;

class InvitationLinkSeeder extends Seeder
{
    public function run()
    {
        // Generate sample links
        InvitationLink::create([
            'unique_code' => 'TEST123',
            'child_name' => 'Restya',
            'parent_names' => 'Bapak Ahmad & Ibu Siti'
        ]);

        InvitationLink::create([
            'unique_code' => 'SAMPLE456',
            'child_name' => 'Rizki', 
            'parent_names' => 'Bapak Budi & Ibu Ani'
        ]);
    }
}