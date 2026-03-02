<?php

namespace App\Livewire;

use App\Models\Jurnal;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.user.user-dashboard')]
#[Title('Riwayat Jurnal Peserta | E-Magang')]
class RiwayatJurnalPeserta extends Component
{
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
        $user = Auth::user();

        $jurnalQuery = Jurnal::where('user_id', $user->id);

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

        $tahunList = Jurnal::where('user_id', $user->id)
            ->selectRaw("YEAR(tgl_jurnal) AS tahun")
            ->distinct()->pluck('tahun');

        return view('livewire.peserta.riwayat-jurnal-peserta', compact('jurnal', 'tahunList'));
    }

    public function cetakPdf()
    {
        $user = Auth::user();

        $query = Jurnal::where('user_id', $user->id);

        if ($this->filterBulan) {
            $query->whereMonth('tgl_jurnal', $this->filterBulan);
        }

        if ($this->filterTahun) {
            $query->whereYear('tgl_jurnal', $this->filterTahun);
        }

        $data = $query->orderBy('tgl_jurnal', 'asc')->get();

        $pdf = Pdf::loadView('livewire.peserta.pdf.rekap-jurnal-peserta', [
            'data' => $data,
            'user' => $user,
            'filterBulan' => $this->filterBulan,
            'filterTahun' => $this->filterTahun,
        ]);

        return response()->streamDownload(
            fn() => print($pdf->output()),
            'rekap-jurnal-peserta.pdf'
        );
    }
}
