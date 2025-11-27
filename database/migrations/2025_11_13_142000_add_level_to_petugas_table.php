<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('petugas', function (Blueprint $table) {
            $table->string('level', 20)->default('petugas')->after('password');
        });

        // Set level admin untuk user pertama
        \DB::table('petugas')->where('id', 1)->update(['level' => 'admin']);
    }

    public function down()
    {
        Schema::table('petugas', function (Blueprint $table) {
            $table->dropColumn('level');
        });
    }
};
