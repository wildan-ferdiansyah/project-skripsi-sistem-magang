<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurnal extends Model
{

    protected $table = 'jurnal';

    protected $fillable = [
        'user_id','tgl_jurnal','kegiatan','approval_status', 'diverifikasi_oleh'
    ];

    protected $casts = ['tgl_jurnal' => 'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function diverifikasiOleh()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
