<?php

namespace App\Livewire;

use App\Models\PesertaProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.auth')]
#[Title('Registrasi | E-Magang')]
class Register extends Component
{
    public $nama_lengkap, $email, $password;
    public $asal_instansi, $jurusan, $no_telp;

    
    public function render()
    {
        return view('livewire.auth.register');
    }

    public function register() 
    {
        $this->validate([
            'nama_lengkap' => 'required|string|max:100|min:4',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'asal_instansi' => 'required|string',
            'jurusan' => 'required|string',
            'no_telp' => 'required|string|max:20',
        ]);

        $user = User::create([
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => 'peserta',
            'email_verified_at' => null, 
        ]);

        PesertaProfile::create([
            'user_id' => $user->id,
            'nama_lengkap' => $this->nama_lengkap,
            'asal_instansi' => $this->asal_instansi,
            'jurusan' => $this->jurusan,
            'no_telp' => $this->no_telp,
        ]);

        Auth::login($user);
        $user->sendEmailVerificationNotification();
        Auth::logout();

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silahkan cek email untuk verifikasi akun');
    }

    
}
