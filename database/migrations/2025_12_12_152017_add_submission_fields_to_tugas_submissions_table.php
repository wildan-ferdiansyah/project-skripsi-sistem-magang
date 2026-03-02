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
        Schema::table('tugas_submission', function (Blueprint $table) {
            if (!Schema::hasColumn('tugas_submission', 'tgl_submit')) {
                $table->timestamp('tgl_submit')->nullable()->after('file_submission');
            }

            $table->string('status')->default('diserahkan')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tugas_submissions', function (Blueprint $table) {
            //
        });
    }
};
