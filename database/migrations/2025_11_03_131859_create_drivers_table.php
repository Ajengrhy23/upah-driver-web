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
    Schema::create('drivers', function (Blueprint $table) {
        $table->id();
        $table->string('nik')->unique();
        $table->string('nama_driver');
        $table->text('alamat');
        $table->string('no_telepon');
        $table->string('no_sim');
        $table->string('nama_keluarga_1');
        $table->string('no_telp_kel_1');
        $table->string('nama_keluarga_2')->nullable();
        $table->string('no_telp_kel_2')->nullable();
        $table->string('pengalaman_kerja_1');
        $table->string('pengalaman_kerja_2')->nullable();
        $table->string('nama_refferensi');
        $table->string('no_telp_refferensi');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
