<?php

namespace App\Livewire;

use App\Models\Pengajuan;
use App\Services\PresensiServices;
use App\Models\HariLibur;
use Carbon\CarbonPeriod;
use App\Models\Presensi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.user.user-dashboard')]
#[Title('Riwayat Presensi Peserta | E-Magang')]

class RiwayatPresensiPeserta extends Component
{
   public $filterBulan = '';
    public $filterTahun = '';
    public $filterStatus = '';
    public $rekap = [];
    public $nilaiPresensi = 0;

    public function render(PresensiServices $service)
    {
        $user = Auth::user();

        $pengajuan = Pengajuan::where('user_id', $user->id)
        ->where('status', 'diterima')
        ->latest()
        ->first();

        if ($pengajuan) {

            $start = $pengajuan->tgl_mulai;
            $end   = $pengajuan->tgl_selesai;

            $totalHariKerja = $service->getTotalHariKerja($pengajuan);

            $presensiApproved = Presensi::where('user_id', $user->id)
                ->whereBetween('tgl_presensi', [$start, $end])
                ->where('approval_status', 'approved')
                ->get();

            $hadir = $presensiApproved->where('status', 'hadir')->count();
            $izin  = $presensiApproved->where('status', 'izin')->count();
            $sakit = $presensiApproved->where('status', 'sakit')->count();

            $alpha = max(0, $totalHariKerja - ($hadir + $izin + $sakit));

            $this->rekap = [
                'hadir' => $hadir,
                'izin'  => $izin,
                'sakit' => $sakit,
                'alpha' => $alpha,
            ];

            $this->nilaiPresensi = $service->hitungPresensi($pengajuan);
        }


       
        $query = Presensi::where('user_id', $user->id)
            ->orderBy('tgl_presensi', 'desc');

        if ($this->filterBulan) {
            $query->whereMonth('tgl_presensi', $this->filterBulan);
        }

        if ($this->filterTahun) {
            $query->whereYear('tgl_presensi', $this->filterTahun);
        }

        if ($this->filterStatus) {
            $query->where('status', $this->filterStatus);
        }

        $presensi = $query->get();

        $tahunList = Presensi::where('user_id', $user->id)
            ->selectRaw('YEAR(tgl_presensi) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        return view('livewire.peserta.riwayat-presensi-peserta', compact('presensi', 'tahunList'));
    }

    public function cetakPdf(Request $request)
    {
        $user = Auth::user();

        $query = Presensi::where('user_id', $user->id)
            ->orderBy('tgl_presensi', 'desc');

        if ($request->bulan) {
            $query->whereMonth('tgl_presensi', $request->bulan);
        }

        if ($request->tahun) {
            $query->whereYear('tgl_presensi', $request->tahun);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $data = $query->get();

        $pdf = Pdf::loadView('livewire.peserta.pdf.rekap-presensi-peserta', [
            'data' => $data,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'status' => $request->status,
            'peserta' => $user->pesertaProfile
        ])->setPaper('A4', 'portrait');

        return $pdf->stream('riwayat-presensi.pdf');
    }
}
