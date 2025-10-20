<?php
// database/migrations/[timestamp]_update_invitation_links_table_complete.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('invitation_links', function (Blueprint $table) {
            // Cek dan tambah kolom yang belum ada
            $columns = [
                'event_location' => 'string',
                'event_address' => 'string', 
                'maps_link' => 'string',
                'event_schedule' => 'text'
            ];
            
            foreach ($columns as $column => $type) {
                if (!Schema::hasColumn('invitation_links', $column)) {
                    if ($type === 'string') {
                        $table->$type($column)->nullable();
                    } else {
                        $table->$type($column)->nullable();
                    }
                }
            }
        });
        
        // Set default values untuk kolom yang baru ditambahkan
        \Illuminate\Support\Facades\DB::table('invitation_links')->update([
            'event_location' => 'Pos Ronda Perum haidar',
            'event_address' => 'Jl. Garuda Kel. Sindangpalay Kota Sukabumi',
            'maps_link' => 'https://maps.app.goo.gl/DVVYmpAPdHERaX9J9',
            'event_schedule' => "11:00 - 11:30 : Sambutan dan Doa\n11:30 - 13:00 : Prosesi Khitanan\n13:00 - 15:00 : Ramah Tamah dan Makan Siang"
        ]);
    }

    public function down()
    {
        Schema::table('invitation_links', function (Blueprint $table) {
            $table->dropColumn(['event_location', 'event_address', 'maps_link', 'event_schedule']);
        });
    }
};