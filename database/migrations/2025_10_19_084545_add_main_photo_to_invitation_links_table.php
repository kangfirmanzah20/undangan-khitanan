<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('invitation_links', function (Blueprint $table) {
            $table->string('main_photo_path')->nullable()->after('event_schedule');
            $table->string('main_photo_caption')->nullable()->after('main_photo_path');
        });
    }

    public function down()
    {
        Schema::table('invitation_links', function (Blueprint $table) {
            $table->dropColumn(['main_photo_path', 'main_photo_caption']);
        });
    }
};