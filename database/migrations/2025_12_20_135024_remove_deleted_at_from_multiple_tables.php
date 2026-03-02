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
       Schema::table('units', function (Blueprint $table) {
            if (Schema::hasColumn('units', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });

        Schema::table('pengajuan', function (Blueprint $table) {
            if (Schema::hasColumn('pengajuan', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });

        Schema::table('presensi', function (Blueprint $table) {
            if (Schema::hasColumn('presensi', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
        Schema::table('penilaian_akhir', function (Blueprint $table) {
            if (Schema::hasColumn('penilaian_akhir', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
        Schema::table('tugas_submission', function (Blueprint $table) {
            if (Schema::hasColumn('tugas_submission', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('multiple_tables', function (Blueprint $table) {
            //
        });
    }
};
