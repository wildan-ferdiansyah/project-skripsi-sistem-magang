<?php

namespace App\Livewire;

use App\Models\HariLibur;
use App\Models\Pengajuan;
use App\Models\Presensi;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.user.user-dashboard')]
#[Title('Presensi Peserta Izin/Sakit | E-Magang')]
class PresensiPeserta extends Component
{
    use WithFileUploads;

    public $status, $keterangan, $surat_pendukung;

    public function render()
    {
        return view('livewire.peserta.presensi-peserta');
    }

    public function ajukanPresensi()
    {
        $user = Auth::user();
        $today = Carbon::today();

         $this->validate([
            'status' => 'required|in:izin,sakit',
            'keterangan' => 'required|string|max:255',
            'surat_pendukung' =>
                'required|file|mimes:pdf,jpg,jpeg|max:4096',
        ]);

        $pengajuan = $user->pengajuan()
        ->where('status', 'diterima')
        ->latest()
        ->first();

        if(!$pengajuan) {
            session()->flash('error', 'Anda belum diterima magang');
            $this->dispatch('toast-error', message: 'Anda belum diterima magang');
            return;
        }

       

        $tglMulai = Carbon::parse($pengajuan->tgl_mulai)->toDateString();
        $tglSelesai = Carbon::parse($pengajuan->tgl_selesai)->toDateString();
        $todayString = $today->toDateString();

        if ($todayString < $tglMulai || $todayString > $tglSelesai) {
            $this->reset(['status', 'keterangan', 'surat_pendukung']);

            session()->flash('error', 'Presensi hanya dapat dilakukan dalam periode magang (' . 
                Carbon::parse($tglMulai)->format('d/m/Y') . ' - ' . 
                Carbon::parse($tglSelesai)->format('d/m/Y') . ').');
            $this->dispatch('toast-error', message: 'Presensi hanya dapat dilakukan dalam periode magang.');
            return;
        }


        if ($today->isWeekend()) {
            $this->reset(['status', 'keterangan', 'surat_pendukung']);
            session()->flash('error', 'Hari ini adalah hari libur (Sabtu/Minggu).');
            $this->dispatch('toast-error', message: 'Hari ini adalah hari libur (Sabtu/Minggu).');
            return;
        }

        if (HariLibur::where('tanggal', $today)->exists()) {
            $this->reset(['status', 'keterangan', 'surat_pendukung']);
            session()->flash('error', 'Hari ini adalah hari libur nasional.');
            $this->dispatch('toast-error', message: 'Hari ini adalah hari libur nasional.');
            return;
        }

        if (Presensi::where('user_id', $user->id)
            ->where('tgl_presensi', $today)
            ->exists()) {

            $this->reset(['status', 'keterangan', 'surat_pendukung']);
            session()->flash('error', 'Presensi hari ini sudah pernah dilakukan.');
            $this->dispatch('toast-error', message: 'Presensi hari ini sudah pernah dilakukan.');
            return;
        }

        $path = $this->surat_pendukung->store('bukti_presensi', 'public');
        Presensi::create([
            'user_id' => $user->id,
            'tgl_presensi' => $today,
            'status' => $this->status,
            'keterangan' => $this->keterangan,
            'surat_pendukung' => $path,
            'approval_status' => 'pending',
        ]);

        session()->flash('success', 'Presensi berhasil diajukan dan menunggu verifikasi.');
        $this->dispatch('toast-success', message: 'Presensi berhasil diajukan dan menunggu verifikasi.');

        $this->reset(['status', 'keterangan', 'surat_pendukung']);




    }
}
