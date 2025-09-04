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
        Schema::create('kamar_kos', function (Blueprint $table) {
            $table->id();
            $table->string('no_kos')->unique();
            $table->integer('lantai');
            $table->decimal('harga', 12, 2);
            $table->enum('status', ['available', 'booked', 'maintenance'])->default('available');
            $table->foreignId('tipe_id')->constrained('tipe_kosan')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamar_kos');
    }
};
