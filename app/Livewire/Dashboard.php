<?php

namespace App\Livewire;

use App\Models\Pengajuan;
use App\Models\Unit;
use App\Models\User;
use Livewire\Attributes\Title;
use Livewire\Component;


#[Title('Dashboard | E-Magang')]
class Dashboard extends Component
{
    public function render()
    {
        // $pesertaAktif = User::where('is_active', true)->where('role', 'peserta')->count();
        $menunggu = Pengajuan::where('status', 'menunggu')->count();
        $verifikasi = Pengajuan::where('status', 'verifikasi')->count();
        $ditolak = Pengajuan::where('status', 'ditolak')->count();

        $bulanIni = Pengajuan::whereMonth('tgl_pengajuan', now()->month)
                    ->whereYear('tgl_pengajuan', now()->year)
                    ->count();
        
        $totalPetugas = User::whereIn('role', ['sekretariat', 'pembimbing', 'lurah'])
                            ->where('is_active', true)
                            ->count();
        
        $totalUnit = Unit::all()->count();
        return view('livewire.sekretariat.dashboard', compact('menunggu', 'verifikasi', 'ditolak', 'bulanIni', 'totalPetugas', 'totalUnit'));
    }
}
