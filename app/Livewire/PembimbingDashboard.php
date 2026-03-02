<?php

namespace App\Livewire;

use App\Models\Pengajuan;
use App\Models\PenilaianAkhir;
use App\Models\TugasSubmission;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;


#[Title('Dashboard Pembimbing | E-Magang')]
#[Layout('components.layouts.sidebar-pembimbing.pembimbing-layout')]
class PembimbingDashboard extends Component
{
    public function render()
    {
        $pembimbingId = Auth::id();

        $totalPeserta = Pengajuan::where('status', 'diterima')
            ->whereHas('unit', fn ($q) =>
                $q->where('pembimbing_id', $pembimbingId)
            )->count();

        $belumDinilai = Pengajuan::where('status', 'diterima')
            ->whereHas('unit', fn ($q) =>
                $q->where('pembimbing_id', $pembimbingId)
            )
            ->whereDoesntHave('penilaianAkhir')
            ->count();

        $sudahDisahkan = PenilaianAkhir::where('status', 'disahkan')
            ->whereHas('pengajuan.unit', fn ($q) =>
                $q->where('pembimbing_id', $pembimbingId)
            )->count();

  
        $totalTugas = TugasSubmission::whereHas('user.pengajuan.unit', fn ($q) =>
            $q->where('pembimbing_id', $pembimbingId)
        )->count();

        $tugasBelumDinilai = TugasSubmission::whereNull('nilai')
            ->whereHas('user.pengajuan.unit', fn ($q) =>
                $q->where('pembimbing_id', $pembimbingId)
            )->count();

        
        return view('livewire.pembimbing.pembimbing-dashboard', compact(
            'totalPeserta',
            'belumDinilai',
            'sudahDisahkan',
            'totalTugas',
            'tugasBelumDinilai',
        ));
    }
}
