<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('peserta', function (Blueprint $table) {
    $table->id('id_peserta');
    $table->foreignId('id_user')
          ->constrained('akun_user', 'id_user');
    $table->foreignId('id_event')
          ->constrained('daftar_event', 'id_event');
    $table->string('status_pendaftaran');
    $table->unique(['id_user', 'id_event']);
    $table->timestamps();
    });
        //
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peserta');
    }

};
