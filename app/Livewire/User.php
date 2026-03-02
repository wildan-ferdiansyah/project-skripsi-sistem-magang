<?php

namespace App\Livewire;

use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.user.user-dashboard')]
#[Title('Dashboard Peserta | E-Magang')]
class User extends Component
{
    public function render()
    {
        $pengajuanTerbaru = Pengajuan::with('unit')
        ->where('user_id', Auth::id())
        ->latest()
        ->first();

        $statusPengajuan = $pengajuanTerbaru->status ?? null;

        return view('livewire.peserta.home', [
            'pengajuanTerbaru' => $pengajuanTerbaru,
            'statusPengajuan'  => $statusPengajuan,
        ]);
    }
}
