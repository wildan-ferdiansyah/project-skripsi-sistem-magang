<?php

namespace App\Livewire;

use App\Models\Presensi;
use App\Models\User;
use App\Services\PresensiServices;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.sidebar-pembimbing.pembimbing-layout')]
#[Title('Rekap Presensi | E-Magang')]
class RekapPresensiPeserta extends Component
{
    public $search = '';
    public $filterTahun = '';

    public $limit = 10;
    public $hasMore = false;
    public $detailModal = false;
    public $selectedUserId;
    public $detailPresensi = [];
    public $detailNama;

    public function loadMore()
    {
        $this->limit += 10;
    }

    public function updatingSearch()
    {
        $this->reset('limit');
    }

    public function updatingFilterTahun()
    {
        $this->reset('limit');
    }

    public function render()
    {
        $pembimbing = Auth::user();

        $pesertaQuery = User::whereHas('pengajuan', function ($q) use ($pembimbing) {
                $q->where('unit_id', $pembimbing->unitDibimbing->id)
                  ->where('status', 'diterima');
            })
            ->with(['pesertaProfile', 'pengajuan' => function($q){
                $q->where('status', 'diterima')->latest();
            }]);

        if ($this->search) {
            $pesertaQuery->whereHas('pesertaProfile', function ($q) {
                $q->where('nama_lengkap', 'like', "%{$this->search}%");
            });
        }

        $totalPeserta = $pesertaQuery->count();

        $peserta = $pesertaQuery
            ->take($this->limit)
            ->get();

        $this->hasMore = $totalPeserta > $this->limit;

        $service = new PresensiServices();

        foreach ($peserta as $p) {

            $pengajuan = $p->pengajuan->first();

            if (!$pengajuan) {
                $p->nilai_presensi = 0;
                $p->rekap_detail = [
                    'hadir' => 0,
                    'izin'  => 0,
                    'sakit' => 0,
                    'alpha' => 0,
                ];
                continue;
            }

            $presensiQuery = Presensi::where('user_id', $p->id)
                ->whereBetween('tgl_presensi', [$pengajuan->tgl_mulai, $pengajuan->tgl_selesai]);

            if ($this->filterTahun) {
                $presensiQuery->whereYear('tgl_presensi', $this->filterTahun);
            }

            $presensi = $presensiQuery->get();

            $hadir = $presensi->where('status', 'hadir')
                   ->where('approval_status', 'diterima')
                   ->count();

            $izin  = $presensi->where('status', 'izin')
                            ->where('approval_status', 'diterima')
                            ->count();

            $sakit = $presensi->where('status', 'sakit')
                            ->where('approval_status', 'diterima')
                            ->count();

            $totalHariKerja = $service->getTotalHariKerja($pengajuan);
            $alpha = max(0, $totalHariKerja - ($hadir + $izin + $sakit));

            $nilai = $service->hitungPresensi($pengajuan);

            $p->nilai_presensi = $nilai;
            $p->rekap_detail = [
                'hadir' => $hadir,
                'izin'  => $izin,
                'sakit' => $sakit,
                'alpha' => $alpha,
            ];
        }

        $tahunList = Presensi::selectRaw('YEAR(tgl_presensi) as tahun')
            ->distinct()
            ->pluck('tahun');

        return view('livewire.pembimbing.rekap-presensi-peserta', compact('peserta', 'tahunList'));
    }

    public function showDetail($userId)
    {
        $this->selectedUserId = $userId;

        $peserta = User::with('pesertaProfile')->findOrFail($userId);

        $this->detailNama = $peserta->pesertaProfile->nama_lengkap;

        $this->detailPresensi = Presensi::where('user_id', $userId)
            ->orderBy('tgl_presensi', 'asc')
            ->get()
            ->toArray();

        $this->detailModal = true;
    }


    public function closeDetail()
    {
        $this->detailModal = false;
    }

    public function cetakDetail($userId)
    {
        $peserta = User::with('pesertaProfile')->findOrFail($userId);

        $presensi = Presensi::where('user_id', $userId)
            ->orderBy('tgl_presensi', 'asc')
            ->get();

        $data = [
            'peserta' => $peserta,
            'presensi' => $presensi,
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('livewire.pembimbing.pdf.presensi-detail', $data)
            ->setPaper('A4', 'portrait');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'detail-presensi-'.$peserta->pesertaProfile->nama_lengkap.'.pdf');
    }

    public function cetakSemua()
    {
        $pembimbing = Auth::user();

        $peserta = User::whereHas('pengajuan', function ($q) use ($pembimbing) {
                $q->where('unit_id', $pembimbing->unitDibimbing->id)
                ->where('status', 'diterima');
            })
            ->with(['pesertaProfile'])
            ->get();

        $dataPresensi = [];

        foreach ($peserta as $p) {

            $query = Presensi::where('user_id', $p->id)
                ->orderBy('tgl_presensi', 'asc');

            if ($this->filterTahun) {
                $query->whereYear('tgl_presensi', $this->filterTahun);
            }

            $dataPresensi[] = [
                'peserta' => $p,
                'presensi' => $query->get(),
            ];
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'livewire.pembimbing.pdf.presensi-semua-peserta',
            compact('dataPresensi')
        )->setPaper('A4', 'portrait');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'rekap-semua-presensi.pdf');
    }

}
