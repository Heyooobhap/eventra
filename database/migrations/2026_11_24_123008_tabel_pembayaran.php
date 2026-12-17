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
        Schema::create('pembayaran', function (Blueprint $table) {

        $table->id('id_pembayaran');

        $table->foreignId('id_user')
              ->nullable()
              ->constrained('akun_user', 'id_user');

        $table->foreignId('id_tiket')
              ->nullable()
              ->constrained('tiket', 'id_tiket');

        $table->foreignId('id_peserta')
              ->nullable()
              ->constrained('peserta', 'id_peserta');

        $table->integer('total_pembayaran');

        $table->string('status_pembayaran');

        $table->dateTime('tanggal_pembayaran')->nullable();

        $table->timestamps();
    });
        //
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
