<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TugasSubmission extends Model
{

    protected $table = 'tugas_submission';

    protected $fillable = ['tugas_id','user_id','file_submission','nilai','dinilai_oleh','dinilai_at', 'tgl_submit','status', 'catatan', 'deskripsi_pengerjaan'];

    protected $casts = [
    'tgl_submit' => 'datetime',
    ];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dinilaiOleh()
    {
        return $this->belongsTo(User::class, 'dinilai_oleh');
    }
}
