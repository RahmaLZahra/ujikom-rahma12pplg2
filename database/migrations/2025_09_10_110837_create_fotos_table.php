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
        Schema::create('fotos', function (Blueprint $table) {
            $table->id();
            $table->string('judul_foto', 255);
            $table->string('file_foto', 255);
            $table->text('deskripsi_foto')->nullable();
            $table->unsignedBigInteger('kategori_id');
            $table->string('status', 50)->default('aktif');
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('kategori_id')
                  ->references('id')
                  ->on('kategori')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fotos', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
        });
        
        Schema::dropIfExists('fotos');
    }
};
