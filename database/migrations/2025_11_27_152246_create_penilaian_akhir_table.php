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
        Schema::create('penilaian_akhir', function (Blueprint $table) {
            $table->id()->primary();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pengajuan_id')->constrained('pengajuan')->cascadeOnDelete();
            $table->integer('nilai_presensi')->nullable();
            $table->integer('nilai_tugas')->nullable();
            $table->integer('nilai_jurnal')->nullable();
            $table->integer('nilai_komunikasi')->nullable();
            $table->integer('nilai_etika')->nullable();
            $table->integer('total')->nullable();
            $table->enum('predikat', ['A', 'B', 'C', 'D', 'E'])->nullable();
            $table->foreignId('dinilai_oleh')->constrained('users');
            $table->timestamp('dinilai_at')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users'); 
            $table->timestamp('diverifikasi_at')->nullable();
            $table->boolean('is_ttd_lurah')->default(false);
            $table->timestamps();
            $table->softDeletes();


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian_akhir');
    }
};
