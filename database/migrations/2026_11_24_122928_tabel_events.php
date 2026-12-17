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
        Schema::create('daftar_event', function (Blueprint $table) {
    $table->id('id_event');
    $table->foreignId('id_admin')
          ->nullable()
          ->constrained('akun_admin', 'id_admin');
    $table->foreignId('id_user')
          ->constrained('akun_user', 'id_user');
    $table->string('nama_event');
    $table->string('gambar');
    $table->string('jenis_event');
    $table->enum('status', ['aktif','pending','gagal','expired']);
    $table->string('tingkat');
    $table->UnsignedInteger('harga');
    $table->UnsignedInteger('htm');
    $table->text('deskripsi');
    $table->string('lokasi');
    $table->UnsignedInteger('kuota');
    $table->text('syarat_ketentuan');
    $table->text('detail_deskripsi');
    $table->date('tanggal_event');
    $table->boolean('is_rekomendasi')->default(false);
    $table->timestamps();
    });
        //
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daftar_event');
    }
};
