<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenilaianAkhir extends Model
{

    protected $table = 'penilaian_akhir';

    protected $fillable = [
        'user_id', 'pengajuan_id','nilai_presensi','nilai_tugas','nilai_jurnal',
        'nilai_komunikasi','nilai_etika','total', 'predikat','dinilai_oleh','diverifikasi_oleh',
        'diverifikasi_at',
        'ttd_lurah',
        'status','ttd_pembimbing', 'dinilai_at'
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dinilaiOleh()
    {
        return $this->belongsTo(User::class, 'dinilai_oleh');
    }

    public function diverifikasiOleh()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }
}
