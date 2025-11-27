<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

        public function up(): void
        {
            Schema::table('fotos', function (Blueprint $table) {
                // Ini adalah perintah untuk menambahkan kolom deleted_at
                $table->softDeletes();
            });
        }

        public function down(): void
        {
            Schema::table('fotos', function (Blueprint $table) {
                // Ini adalah perintah untuk menghapus kolom deleted_at
                $table->dropSoftDeletes();
            });
        }
    };
