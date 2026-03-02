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
        Schema::table('penilaian_akhir', function (Blueprint $table) {
            $table->decimal('nilai_presensi', 5, 2)->nullable()->change();
            $table->decimal('nilai_tugas', 5, 2)->nullable()->change();
            $table->decimal('nilai_jurnal', 5, 2)->nullable()->change();
            $table->decimal('nilai_komunikasi', 5, 2)->nullable()->change();
            $table->decimal('nilai_etika', 5, 2)->nullable()->change();
            $table->decimal('total', 5, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penilaian_akhir', function (Blueprint $table) {
            //
        });
    }
};
