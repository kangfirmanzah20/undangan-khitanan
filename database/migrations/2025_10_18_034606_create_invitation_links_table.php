<?php
// database/migrations/2025_10_18_034606_create_invitation_links_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvitationLinksTable extends Migration
{
    public function up()
    {
        Schema::create('invitation_links', function (Blueprint $table) {
            $table->id();
            $table->string('unique_code')->unique();
            $table->string('guest_name')->nullable();
            $table->string('child_name')->default('Restya');
            $table->string('parent_names')->default('Bapak dan Ibu');
            $table->string('event_date')->default('Sabtu, 11 Maret 2026');
            $table->string('event_time')->default('11:00 - 15:00 WIB');
            $table->string('event_location')->default('Pos Ronda Perum haidar');
            $table->string('event_address')->default('Jl. Garuda Kel. Sindangpalay Kota Sukabumi');
            $table->string('maps_link')->default('https://maps.app.goo.gl/DVVYmpAPdHERaX9J9');
            $table->text('event_schedule')->nullable(); // ✅ TAMBAH FIELD BARU
            $table->boolean('is_used')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('invitation_links');
    }
}