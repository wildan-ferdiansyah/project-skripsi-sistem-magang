<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    protected $table = 'users';
    protected $dates = ['deleted_at'];
    protected $fillable = [
       'email','password','role','email_verified_at', 'is_active'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];



    

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean'
        ];
    }

    public function pesertaProfile()
    {
        return $this->hasOne(PesertaProfile::class);
    }

    public function instansiProfile()
    {
        return $this->hasOne(InstansiProfile::class);
    }

    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class);
    }

    public function presensi()
    {
        return $this->hasMany(Presensi::class);
    }

    public function jurnal()
    {
        return $this->hasMany(Jurnal::class);
    }

    public function tugasSubmission()
    {
        return $this->hasMany(TugasSubmission::class);
    }

     public function penilaianAkhir()
    {
        return $this->hasOne(PenilaianAkhir::class);
    }

    public function unitDibimbing()
    {
        return $this->hasOne(Unit::class, 'pembimbing_id');
    }

    public function tugasDibuat()
    {
        return $this->hasMany(Tugas::class, 'pembimbing_id');
    }

    public function presensiDiverifikasi()
    {
        return $this->hasMany(Presensi::class, 'diverifikasi_oleh');
    }

    public function jurnalDiverifikasi()
    {
        return $this->hasMany(Jurnal::class, 'diverifikasi_oleh');
    }

    public function submissionDinilai()
    {
        return $this->hasMany(TugasSubmission::class, 'dinilai_oleh');
    }

    public function penilaianDibuat()
    {
        return $this->hasMany(PenilaianAkhir::class, 'dinilai_oleh');
    }

    public function pengajuanDisetujui()
    {
        return $this->hasMany(Pengajuan::class, 'disetujui_oleh');
    }

    public function penilaianDiverifikasi()
    {
        return $this->hasMany(PenilaianAkhir::class, 'diverifikasi_oleh');
    }

    public function hasPengajuanAktif()
    {
        return $this->pengajuan()
            ->where('status', 'diterima')
            ->whereDate('tgl_mulai', '<=', now())
            ->whereDate('tgl_selesai', '>=', now())
            ->first();
    }


    public function isPeriodeAktif(): bool
    {
        return $this->pengajuan()
            ->where('status', 'diterima')
            ->whereDate('tgl_mulai', '<=', now())
            ->whereDate('tgl_selesai', '>=', now())
            ->exists();
    }

    // public function isPeriodeAktif()
    // {
    //     $pengajuan = $this->pengajuanAktif();
    //     if (!$pengajuan) return false;

    //     return now()->between($pengajuan->tgl_mulai, $pengajuan->tgl_selesai);
    // }

    // public function isPeriodeSelesai()
    // {
    //     $pengajuan = $this->pengajuanAktif();
    //     if (!$pengajuan) return false;

    //     return now()->gt($pengajuan->tgl_selesai);
    // }

    public function isPeriodeSelesai(): bool
    {
        return $this->pengajuan()
            ->where('status', 'diterima')
            ->whereDate('tgl_selesai', '<', now())
            ->exists();
    }


    

    
}
