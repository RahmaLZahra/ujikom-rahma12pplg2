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
        Schema::table('kategori', function (Blueprint $table) {
            if (!Schema::hasColumn('kategori', 'created_at')) {
                $table->timestamp('created_at')->useCurrent()->after('judul');
            }
            if (!Schema::hasColumn('kategori', 'updated_at')) {
                $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate()->after('created_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kategori', function (Blueprint $table) {
            if (Schema::hasColumn('kategori', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
            if (Schema::hasColumn('kategori', 'created_at')) {
                $table->dropColumn('created_at');
            }
        });
    }
};
