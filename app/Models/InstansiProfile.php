<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InstansiProfile extends Model
{
    use SoftDeletes;

    protected $table = 'instansi_profile';

    protected $fillable = ['user_id','nama_lengkap','nip','jabatan', 'ttd'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
