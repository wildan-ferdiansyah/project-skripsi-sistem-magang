<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{

    protected $table = 'units';
    protected $fillable = ['nama_unit'];

    public function pembimbing()
    {
        return $this->belongsTo(User::class, 'pembimbing_id');
    }

    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class);
    }

    // Relasi ke Tugas
    public function tugas()
    {
        return $this->hasMany(Tugas::class);
    }
}
