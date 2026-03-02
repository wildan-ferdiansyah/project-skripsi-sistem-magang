<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tugas extends Model
{
    use SoftDeletes;

    protected $table = 'tugas';

    protected $fillable = ['judul','deskripsi', 'tgl_deadline','dibuat_oleh', 'pembimbing_id', 'status',
        'unit_id',];

    public function pembimbing()
    {
        return $this->belongsTo(User::class, 'pembimbing_id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function submissions()
    {
        return $this->hasMany(TugasSubmission::class);
    }

}
