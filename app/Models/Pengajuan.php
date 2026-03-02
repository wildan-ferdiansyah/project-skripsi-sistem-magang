<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{

    protected $table = 'pengajuan';

    protected $fillable = [
        'user_id','surat_pengantar','status','surat_balasan',
        'mode_pengajuan','tgl_pengajuan',
        'tgl_mulai','tgl_selesai','tgl_diterima','keterangan', 'disetujui_oleh',
        'disetujui_at', 'diverifikasi_oleh', 'verifikasi_at',
        'ttd_lurah',
        'unit_id',
    ];

    protected $casts = [
        'tgl_mulai' => 'date',
        'tgl_selesai' => 'date',
        'tgl_pengajuan' => 'date',
        'tgl_diterima' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function disetujuiOleh()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function diverifikasiOleh()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function penilaianAkhir()
    {
        return $this->hasOne(
            PenilaianAkhir::class,
            'pengajuan_id', // FK di tabel penilaian_akhir
            'id'             // PK di pengajuan
        );
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'diterima')
                    ->whereDate('tgl_mulai', '<=', now())
                    ->whereDate('tgl_selesai', '>=', now());
    }
}
