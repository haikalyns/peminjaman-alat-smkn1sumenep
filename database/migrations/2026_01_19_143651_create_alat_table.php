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
    Schema::create('alats', function (Blueprint $table) {
        $table->id();
        $table->string('nama_alat', 191);
        $table->integer('stok')->default(0);

        $table->foreignId('kategori_id')
              ->constrained('kategoris')
              ->cascadeOnDelete();

        $table->string('kondisi', 50);
        $table->timestamps();
    });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alats');
    }
};
