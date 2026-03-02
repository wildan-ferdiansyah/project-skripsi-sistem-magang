<?php

namespace App\Livewire;

use App\Models\Jurnal;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
#[Title('Rekap Jurnal | E-Magang')]
#[Layout('components.layouts.sidebar-pembimbing.pembimbing-layout')]
class RekapJurnalPeserta extends Component
{
    public $filterUser = '';
    public $filterBulan = '';
    public $filterTahun = '';
    public $limit = 10;
    public $hasMore = false;

    public function loadMore()
    {
        $this->limit += 10;
    }

    public function render()
    {
        $pembimbing = Auth::user();

        $pesertaList = User::whereHas('pengajuan', function ($q) use ($pembimbing) {
                $q->where('unit_id', $pembimbing->unitDibimbing->id)
                  ->where('status', 'diterima');
            })
            ->with('pesertaProfile')
            ->get();

        $jurnalQuery = Jurnal::with(['user.pesertaProfile'])
            ->whereHas('user.pengajuan', function ($q) use ($pembimbing) {
                $q->where('unit_id', $pembimbing->unitDibimbing->id)
                  ->where('status', 'diterima');
            });

        if ($this->filterUser) {
            $jurnalQuery->where('user_id', $this->filterUser);
        }

        if ($this->filterBulan) {
            $jurnalQuery->whereMonth('tgl_jurnal', $this->filterBulan);
        }

        if ($this->filterTahun) {
            $jurnalQuery->whereYear('tgl_jurnal', $this->filterTahun);
        }

        $total = $jurnalQuery->count();

        $jurnal = $jurnalQuery
            ->orderBy('tgl_jurnal', 'desc')
            ->take($this->limit)
            ->get();

        $this->hasMore = $total > $this->limit;

        $tahunList = Jurnal::selectRaw("YEAR(tgl_jurnal) AS tahun")
            ->distinct()
            ->pluck('tahun');

        return view('livewire.pembimbing.rekap-jurnal-peserta', compact('jurnal', 'pesertaList', 'tahunList'));
    }

    public function cetakPdf()
    {
        $pembimbing = Auth::user();

        $jurnalQuery = Jurnal::with(['user.pesertaProfile'])
            ->whereHas('user.pengajuan', function ($q) use ($pembimbing) {
                $q->where('unit_id', $pembimbing->unitDibimbing->id)
                ->where('status', 'diterima');
            });

        if ($this->filterUser) {
            $jurnalQuery->where('user_id', $this->filterUser);
        }

        if ($this->filterBulan) {
            $jurnalQuery->whereMonth('tgl_jurnal', $this->filterBulan);
        }

        if ($this->filterTahun) {
            $jurnalQuery->whereYear('tgl_jurnal', $this->filterTahun);
        }

        $data = $jurnalQuery->orderBy('tgl_jurnal', 'asc')->get();

        $pdf = Pdf::loadView('livewire.pembimbing.pdf.rekap-jurnal', [
            'data' => $data,
            'filterBulan' => $this->filterBulan,
            'filterTahun' => $this->filterTahun,
        ])->setPaper('A4', 'portrait');

        return response()->streamDownload(
            fn () => print($pdf->output()),
            'rekap-jurnal-peserta.pdf'
        );
    }
}
