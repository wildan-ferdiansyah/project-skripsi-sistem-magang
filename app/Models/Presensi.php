<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{

    protected $table = 'presensi';

    protected $fillable = [
        'user_id','tgl_presensi',
        'status','surat_pendukung','approval_status',
        'diverifikasi_oleh', 'keterangan', 'alasan_penolakan',
        'diverifikasi_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function diverifikasiOleh()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
