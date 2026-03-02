<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;


#[Title('Login | E-Magang')]
#[Layout('components.layouts.auth')]
class Login extends Component
{
    public $email, $password;
    public function render()
    {
        return view('livewire.auth.login');
    }

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $this->email)->first();

        if(!$user || !Hash::check($this->password, $user->password)){
            session()->flash('error', 'Email atau password salah');
            return;
        }

        if(is_null($user->email_verified_at)){
            session()->flash('error', 'Silahkan verifikasi email anda terlebih dahulu');
            return;
        }

        Auth::login($user);

        switch ($user->role) {
            case 'pembimbing':
                return redirect()->route('pembimbing-dashboard');
            case 'lurah':
                return redirect()->route('lurah-dashboard');
            case 'sekretariat':
                return redirect()->route('sekretariat-dashboard');
            default:
                return redirect()->route('peserta-home');
        }        
    }
}
