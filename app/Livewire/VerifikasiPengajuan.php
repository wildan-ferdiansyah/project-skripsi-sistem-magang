<?php

namespace App\Livewire;

use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use setasign\Fpdi\Fpdi;

#[Title('Verifikasi Pengajuan Lurah | E-Magang')]
#[Layout('components.layouts.sidebar-lurah.lurah-layout')]



class VerifikasiPengajuan extends Component
{
    public $search;
    public $filterStatus = 'verifikasi';
    public function render()
    {
        $query = Pengajuan::with(['user', 'unit', 'diverifikasiOleh'])
        ->whereIn('status', ['verifikasi', 'diterima']);

        if ($this->filterStatus !== 'semua') {
            $query->where('status', $this->filterStatus);
        }

        $pengajuan = $query->latest()->get();

        
        return view('livewire.lurah.verifikasi-pengajuan', compact('pengajuan'));
    }

    public function sign($id)
    {
        $pengajuan = Pengajuan::with('user')->findOrFail($id);

        if (!$pengajuan->surat_balasan) {
            session()->flash('error', 'Surat balasan belum tersedia.');
            $this->dispatch('toast-error', message: 'Surat balasan belum tersedia.');
            return;
        }

        $user = Auth::user();

        $ttd = $user->instansiProfile->ttd ?? null;

        if (!$ttd) {
            session()->flash('error', 'Tanda tangan Lurah belum diunggah.');
            $this->dispatch('toast-error', message: 'Tanda tangan Lurah belum diunggah.');
            return;
        }

        $ttd = str_replace('ttd/', '', $ttd);
        $fullPath = 'ttd/' . $ttd;

        if (!Storage::disk('public')->exists($fullPath)) {
            session()->flash('error', 'File tanda tangan tidak ditemukan.');
            $this->dispatch('toast-error', message: 'File tanda tangan tidak ditemukan.');
            return;
        }

        $signature = Storage::disk('public')->path($fullPath);
        $sourcePdf = Storage::disk('public')->path($pengajuan->surat_balasan);

        $outputPath = 'surat_balasan/signed_' . $pengajuan->id . '.pdf';
        $outputFull = Storage::disk('public')->path($outputPath);

        $namaLurah = strtoupper($user->instansiProfile->nama_lengkap);
        $nipLurah = $user->instansiProfile->nip ?? '-';

        $pdf = new Fpdi();
        $pdf->setSourceFile($sourcePdf);

        $pageCount = $pdf->setSourceFile($sourcePdf);

        for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {

            $tpl = $pdf->importPage($pageNo);
            $size = $pdf->getTemplateSize($tpl);

            $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
            $pdf->useTemplate($tpl);

            if ($pageNo == $pageCount) {

                $width = 40;
                $height = 25;

                $x = 20;
                $y = $size['height'] - $height - 40;

                $pdf->Image($signature, $x, $y, $width, $height);

                $textY = $y + $height + 5;

                $pdf->SetFont('Arial', 'B', 10);
                $pdf->SetXY($x, $textY);
                $pdf->Cell($width, 5, $namaLurah, 0, 2, 'L');

                $pdf->SetFont('Arial', '', 10);
                $pdf->SetX($x);
                $pdf->Cell($width, 5, 'NIP. ' . $nipLurah, 0, 1, 'L');
            }
        }

        $pdf->Output($outputFull, 'F');

        $pengajuan->update([
            'status'         => 'diterima',
            'keterangan'     => 'Magang ACC',
            'surat_balasan'  => $outputPath,
            'disetujui_oleh' => Auth::id(),
            'disetujui_at'   => now(),
        ]);

        $pengajuan->user->update([
            'is_active' => true
        ]);

        session()->flash('success', 'Surat berhasil ditandatangani.');
        $this->dispatch('toast-success', message: 'Surat berhasil ditandatangani.');
    }
}
