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
        Schema::create('tugas', function (Blueprint $table) {
            $table->id()->primary();
            $table->foreignId('pembimbing_id')->constrained('users')->cascadeOnDelete(); 
            $table->foreignId('unit_id')->nullable()->constrained('units');
            $table->string('judul');
            $table->text('deskripsi');
            $table->date('tgl_deadline')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};
