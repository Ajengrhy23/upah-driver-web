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
    Schema::create('upahs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('driver_id')->constrained('drivers')->onDelete('cascade');
        $table->date('tanggal');
        $table->integer('jumlah_km');
        $table->integer('upah_per_km');
        $table->integer('bonus driver')->default(0);
        $table->integer('total_upah');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('upahs');
    }
};
