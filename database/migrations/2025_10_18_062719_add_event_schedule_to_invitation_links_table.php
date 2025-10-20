<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('invitation_links', function (Blueprint $table) {
            // ✅ Tambahkan kolom yang missing
            if (!Schema::hasColumn('invitation_links', 'event_schedule')) {
                $table->text('event_schedule')->nullable()->after('maps_link');
            }
            
            if (!Schema::hasColumn('invitation_links', 'event_location')) {
                $table->string('event_location')->default('Pos Ronda Perum haidar')->after('event_time');
            }
            
            if (!Schema::hasColumn('invitation_links', 'event_address')) {
                $table->string('event_address')->default('Jl. Garuda Kel. Sindangpalay Kota Sukabumi')->after('event_location');
            }
            
            if (!Schema::hasColumn('invitation_links', 'maps_link')) {
                $table->string('maps_link')->default('https://maps.app.goo.gl/DVVYmpAPdHERaX9J9')->after('event_address');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('invitation_links', function (Blueprint $table) {
            // Optional: Hapus kolom jika rollback
            $table->dropColumn(['event_schedule', 'event_location', 'event_address', 'maps_link']);
        });
    }
};