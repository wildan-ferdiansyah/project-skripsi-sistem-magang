<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PesertaProfile extends Model
{
    use SoftDeletes;

    protected $table = 'peserta_profile';

    protected $fillable = [
        'user_id','nama_lengkap','asal_instansi','jurusan','no_telp'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
