<?php

namespace App\Livewire;

use App\Models\Pengajuan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Rekap Pengajuan Sekretariat | E-Magang')]

class RekapPengajuanSekretariat extends Component
{
     public $search = '';
     public $filterStatus = 'semua';
     public $filterBulan = '';
     public $filterTahun = '';
     public $limit = 10;

     public function loadMore()
    {
        $this->limit += 10;
    }

    public function updatingSearch()
    {
        $this->reset('limit');
    }

    public function updatingFilterStatus()
    {
        $this->reset('limit');
    }

    public function updatingFilterBulan()
    {
        $this->reset('limit');
    }

    public function updatingFilterTahun()
    {
        $this->reset('limit');
    }

    public function getPengajuanQuery()
    {
        $query = Pengajuan::with(['user.pesertaProfile', 'unit', 'diverifikasiOleh'])
            ->orderBy('created_at', 'desc');

       
        if ($this->filterStatus !== 'semua') {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterBulan) {
            $query->whereMonth('tgl_pengajuan', $this->filterBulan);
        }

        if ($this->filterTahun) {
            $query->whereYear('tgl_pengajuan', $this->filterTahun);
        }

        return $query;
    }
    public function render()
    {
        $query = $this->getPengajuanQuery()->take($this->limit)->get();

        $hasMore = $this->getPengajuanQuery()->count() > $this->limit;

        $tahunList = Pengajuan::selectRaw('YEAR(tgl_pengajuan) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');
        return view('livewire.sekretariat.rekap-pengajuan-sekretariat', compact('query', 'hasMore', 'tahunList'));
    }

    public function cetakPdf(Request $request)
    {
        $query = Pengajuan::with(['user.pesertaProfile', 'unit'])
            ->orderBy('tgl_pengajuan', 'desc');

        if ($request->status && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        if ($request->bulan) {
            $query->whereMonth('tgl_pengajuan', $request->bulan);
        }

        if ($request->tahun) {
            $query->whereYear('tgl_pengajuan', $request->tahun);
        }

        $data = $query->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('livewire.sekretariat.pdf.pdf-pengajuan', [
                'data'   => $data,
                'filterBulan' => $request->bulan,
                'filterTahun' => $request->tahun
            ])
            ->setPaper('A4', 'portrait');

        return $pdf->stream('rekap-pengajuan.pdf');
    }


    
}
