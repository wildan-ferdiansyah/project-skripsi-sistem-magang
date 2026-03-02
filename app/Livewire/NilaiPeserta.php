<?php

namespace App\Livewire;

use App\Models\Pengajuan;
use App\Models\PenilaianAkhir;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.user.user-dashboard')]
#[Title('Lihat Nilai Akhir | E-Magang')]
class NilaiPeserta extends Component
{

    public $pengajuan;
    public $penilaian;

    public function mount()
    {
        $this->pengajuan = Pengajuan::where('user_id', Auth::id())
            ->where('status', 'diterima')
            ->first();

        if ($this->pengajuan) {
            $this->penilaian = PenilaianAkhir::with('dinilaiOleh')
                ->where('pengajuan_id', $this->pengajuan->id)
                ->first();
        }
    }
    public function render()
    {
        return view('livewire.peserta.nilai-peserta');
    }

    public function downloadPdf()
    {
        $penilaian = PenilaianAkhir::with([
                'user.pesertaProfile',
                'dinilaiOleh.instansiProfile',
                'diverifikasiOleh.instansiProfile',
                'pengajuan.unit',
            ])
            ->where('user_id', Auth::id())
            ->where('status', 'disahkan')
            ->firstOrFail();
        
        $ttdPembimbingPath = storage_path('app/public/' . $penilaian->dinilaiOleh->instansiProfile->ttd);
        $ttdLurahPath = storage_path('app/public/' . $penilaian->diverifikasiOleh->instansiProfile->ttd);

        $ttdPembimbing = 'data:' . mime_content_type($ttdPembimbingPath) . ';base64,' . base64_encode(file_get_contents($ttdPembimbingPath));
        $ttdLurah = 'data:' . mime_content_type($ttdLurahPath) . ';base64,' . base64_encode(file_get_contents($ttdLurahPath));

        $pdf = Pdf::loadView('livewire.peserta.pdf.penilaian-akhir', [
            'penilaian' => $penilaian,
            'ttdPembimbing' => $ttdPembimbing,
            'ttdLurah' => $ttdLurah,
        ])->setPaper('A4');

        return response()->streamDownload(
            fn () => print($pdf->output()),
            'Penilaian-Akhir-' . $penilaian->user->pesertaProfile->nama_lengkap . '.pdf'
        );
    }
}
