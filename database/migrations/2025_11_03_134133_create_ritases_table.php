<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ritase', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('drivers')->onDelete('cascade');
            $table->date('tanggal');
            $table->string('Alamat muat', 100);
            $table->string('Alamat bongkar', 100);
            $table->decimal('jarak_km', 8, 2)->default(0);
            $table->decimal('upah_per_rit', 12, 2)->default(0);
            $table->integer('jumlah_rit')->default(0);
            $table->decimal('total_upah', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ritase');
    }
};
