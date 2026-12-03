<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catatan_pendampingan_gpk', function (Blueprint $table) {
            $table->increments('id_catatan_pendampingan_gpk');
            $table->unsignedInteger('id_siswa');
            $table->unsignedInteger('id_gpk');
            $table->date('tanggal_catatan');
            $table->text('catatan');
            $table->text('tindak_lanjut')->nullable();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswa')->restrictOnDelete();
            $table->foreign('id_gpk')->references('id_pengguna')->on('pengguna')->restrictOnDelete();
            $table->index(['id_siswa', 'tanggal_catatan'], 'idx_catatan_gpk_siswa_tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_pendampingan_gpk');
    }
};
