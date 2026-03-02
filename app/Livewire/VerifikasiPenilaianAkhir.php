<?php

namespace App\Livewire;

use App\Models\InstansiProfile;
use App\Models\PenilaianAkhir;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;


#[Title('Verifikasi Penilaian Akhir Lurah | E-Magang')]
#[Layout('components.layouts.sidebar-lurah.lurah-layout')]
class VerifikasiPenilaianAkhir extends Component
{
    public $detailModal = false;
    public $selected;

    public function render()
    {
        $penilaian = PenilaianAkhir::with('user.pesertaProfile')
            ->where('status', 'disetujui_pembimbing')
            ->latest()
            ->get();

        return view('livewire.lurah.verifikasi-penilaian-akhir', compact('penilaian'));
    }

    public function openDetail($id)
    {
        $this->selected = PenilaianAkhir::with([
            'user.pesertaProfile',
            'dinilaiOleh.instansiProfile'
        ])->findOrFail($id);

        $this->detailModal = true;
    }

    public function sahkan($id)
    {
        $penilaian = PenilaianAkhir::findOrFail($id);
        $ttdLurah = InstansiProfile::where('user_id', Auth::id())->first();

        if (!$ttdLurah || !$ttdLurah->ttd) {
            session()->flash('error', 'TTD lurah belum diunggah');
            $this->dispatch('toast-error', message: 'TTD lurah belum diunggah');
            return;
        }

        $penilaian->update([
            'status' => 'disahkan',
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_at' => now(),
            'ttd_lurah' => $ttdLurah->ttd,
        ]);

        session()->flash('success', 'Penilaian akhir berhasil disahkan');
        $this->dispatch('toast-success', message: 'Penilaian akhir berhasil disahkan');

        $this->detailModal = false;
    }

}
