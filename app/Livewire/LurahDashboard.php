<?php

namespace App\Livewire;

use App\Models\Pengajuan;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Dashboard Lurah | E-Magang')]
#[Layout('components.layouts.sidebar-lurah.lurah-layout')]
class LurahDashboard extends Component
{
    public function render()
    {
        $perluTandaTangan = Pengajuan::where('status', 'verifikasi')->count();
        $sudahDitandatangani = Pengajuan::where('status', 'diterima')->count();
        $pesertaAktif = User::where('is_active', true)->where('role', 'peserta')->count();
        $bulanIni = now()->month;
        $tahunIni = now()->year;

        $pengajuanBulanIni = Pengajuan::whereMonth('tgl_pengajuan', $bulanIni)
                                    ->whereYear('tgl_pengajuan', $tahunIni)
                                    ->count();

        $diverifikasiBulanIni = Pengajuan::whereMonth('verifikasi_at', $bulanIni)
                                        ->whereYear('verifikasi_at', $tahunIni)
                                        ->count();

        $ditandatanganiBulanIni = Pengajuan::whereMonth('disetujui_at', $bulanIni)
                                        ->whereYear('disetujui_at', $tahunIni)
                                        ->count();
        return view('livewire.lurah.lurah-dashboard', [
            'perluTandaTangan'      => $perluTandaTangan,
            'sudahDitandatangani'   => $sudahDitandatangani,
            'pesertaAktif'          => $pesertaAktif,
            'pengajuanBulanIni'     => $pengajuanBulanIni,
            'diverifikasiBulanIni'  => $diverifikasiBulanIni,
            'ditandatanganiBulanIni'=> $ditandatanganiBulanIni,
        ]);
    }
}
