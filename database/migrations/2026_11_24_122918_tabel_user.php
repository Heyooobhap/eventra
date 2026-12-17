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
        Schema::create('akun_user', function (Blueprint $table) {
    $table->id('id_user');
    $table->string('nama');
    $table->string('email')->unique();
    $table->string('password');
    $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable();
    $table->string('no_telepon')->nullable();
    $table->date('tanggal_lahir')->nullable();
    $table->softDeletes();
    $table->timestamps();
    });
        //
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('akun_user');
    }
};
