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
            $table->decimal('total', 5, 2)
                ->nullable()
                ->change();
            $table->enum('status', [
                'draft',
                'disetujui_pembimbing',
                'disahkan'
            ])->default('draft')->after('predikat');

            $table->string('ttd_pembimbing')
                ->nullable()
                ->after('dinilai_at');

            $table->string('ttd_lurah')
                ->nullable()
                ->after('diverifikasi_at');
            
            if (Schema::hasColumn('penilaian_akhir', 'is_ttd_lurah')) {
                $table->dropColumn('is_ttd_lurah');
            }
        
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
