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
        Schema::create('tiket', function (Blueprint $table) {
    $table->id('id_tiket');
    $table->foreignId('id_user')
          ->constrained('akun_user', 'id_user');
    $table->foreignId('id_event')
          ->constrained('daftar_event', 'id_event');
    $table->string('nomor_tiket')->unique();
    $table->UnsignedInteger('jumlah');
    $table->timestamps();
    });
        //
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tiket');
    }
};
