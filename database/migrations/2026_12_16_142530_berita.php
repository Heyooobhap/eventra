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
        Schema::create('berita', function (Blueprint $table) {
            $table->id('id_berita');

            $table->unsignedBigInteger('id_admin');

            $table->string('judul_berita', 150);

            $table->string('gambar_berita', 255);

            $table->longText('isi_berita');

            $table->enum('status_berita', [
                'draft',
                'publikasi'
            ])->default('draft');

            $table->dateTime('tanggal_publikasi')->nullable();

            $table->timestamps();

            $table->foreign('id_admin')
                ->references('id_admin')
                ->on('akun_admin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};