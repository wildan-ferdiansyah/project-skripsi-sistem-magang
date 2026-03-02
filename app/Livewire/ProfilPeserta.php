<?php

namespace App\Livewire;

use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.user.user-dashboard')]
#[Title('Profil Peserta | E-Magang')]
class ProfilPeserta extends Component
{
    public $email, $nama_lengkap, $asal_instansi, $jurusan, $no_telp, $password;

    public $bolehEditNama = true; 
    public $bolehEditInstansi = true;
    public $bolehEditKontak = true;
    public $bolehEditPassword = true;

    public function mount()
    {
        $user = Auth::user();
        $profil = $user->pesertaProfile;

        $this->email          = $user->email;
        $this->nama_lengkap   = $profil->nama_lengkap;
        $this->asal_instansi  = $profil->asal_instansi;
        $this->jurusan        = $profil->jurusan;
        $this->no_telp        = $profil->no_telp;

        $pengajuan = Pengajuan::where('user_id', $user->id)
                              ->latest()
                              ->first();

        if ($pengajuan) {
            switch ($pengajuan->status) {
                case 'menunggu':
                    $this->bolehEditNama = false;
                    break;

                case 'diterima':
                    $this->bolehEditNama = false;
                    $this->bolehEditInstansi = false;
                    $this->bolehEditKontak = false;
                    break;

                case 'verifikasi':
                    $this->bolehEditNama = false;
                    $this->bolehEditInstansi = false;
                    $this->bolehEditKontak = false;
                    break;

                case 'ditolak':
                    $this->bolehEditNama = true;
                    $this->bolehEditInstansi = true;
                    $this->bolehEditKontak = true;
                    break;
            }
        }

    }

    public function update()
    {
        $this->validate([
            'nama_lengkap'  => $this->bolehEditNama ? 'required|string|min:3|max:100' : 'nullable',
            'asal_instansi' => $this->bolehEditInstansi ? 'required|string|max:150' : 'nullable',
            'no_telp'       => $this->bolehEditKontak ? 'required|string|max:20' : 'nullable',
            'password'      => $this->password ? 'min:8' : 'nullable',
        ]);

        $user = Auth::user();
        $profil = $user->pesertaProfile;

        if ($this->bolehEditNama) {
            $profil->nama_lengkap = $this->nama_lengkap;
        }

        if ($this->bolehEditInstansi) {
            $profil->asal_instansi = $this->asal_instansi;
        }

        if ($this->bolehEditKontak) {
            $profil->no_telp = $this->no_telp;
        }

        $profil->save();

        if ($this->password) {
            $user->password = Hash::make($this->password);
            $user->save();
        }

        session()->flash('success', 'Profil berhasil diperbarui.');
        $this->dispatch('toast-success', message: 'Profil berhasil diperbarui.');
    }

    public function render()
    {
        return view('livewire.peserta.profil-peserta');
    }
}
