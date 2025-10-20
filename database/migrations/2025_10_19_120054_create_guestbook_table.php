<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('guestbooks', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->text('message');
    $table->enum('attendance', ['hadir', 'tidak_hadir'])->default('hadir');
    $table->string('invitation_code')->nullable(); // Pastikan ada
    $table->boolean('is_approved')->default(false);
    $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('guestbooks');
    }
};