<?php

namespace App\Livewire;

use App\Models\HariLibur;
use App\Models\Pengajuan;
use App\Models\Presensi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;


#[Title('Kelola Presensi Pembimbing | E-Magang')]
#[Layout('components.layouts.sidebar-pembimbing.pembimbing-layout')]
class KelolaPresensi extends Component
{
    public $tanggal;
    public $filterStatus = '';
    public $alasanPenolakan;
    public $selectedPresensi;

    public function mount()
    {
        $this->tanggal = Carbon::today()->format('Y-m-d');
    }

    public function render()
    {
        $pembimbing = Auth::user();
        $today = Carbon::today()->toDateString();

        $peserta = User::whereHas('pengajuan', function ($q) use ($pembimbing, $today) {
            $q->where('unit_id', $pembimbing->unitDibimbing->id)
            ->where('status', 'diterima')
            ->whereDate('tgl_mulai', '<=', $today)
            ->whereDate('tgl_selesai', '>=', $today);
        })
        ->whereDoesntHave('presensi', function ($q) use ($today) {
            $q->whereDate('tgl_presensi', $today);
        })
        ->with('pesertaProfile')
        ->get();

        $pending = Presensi::where('approval_status', 'pending')
            ->whereHas('user.pengajuan', function ($q) use ($pembimbing) {
                $q->where('unit_id', $pembimbing->unitDibimbing->id);
            })
            ->get();

        return view('livewire.pembimbing.kelola-presensi', [
            'peserta' => $peserta,
            'pending' => $pending
        ]);
    }

    private function validatePresensi($user_id)
    {
        $today = Carbon::today();

        if ($today->isWeekend()) {
            session()->flash('error', 'Presensi tidak bisa dilakukan di hari libur (Sabtu/Minggu)');
            $this->dispatch('toast-error', message: 'Presensi tidak bisa dilakukan di hari libur (Sabtu/Minggu)');
            return;
        }

        if (HariLibur::where('tanggal', $today)->exists()) {
            session()->flash('error', 'Presensi tidak bisa dilakukan di hari libur (Hari Libur)');
            $this->dispatch('toast-error', message: 'Presensi tidak bisa dilakukan di hari libur (Hari Libur)');
            return;
        }
        

        $pengajuan = Pengajuan::where('user_id', $user_id)
                ->where('status', 'diterima')
                ->whereDate('tgl_mulai', '<=', $today)
                ->whereDate('tgl_selesai', '>=', $today)
                ->first();

        if (!$pengajuan) {
            session()->flash('error', 'Anda belum diterima magang');
            $this->dispatch('toast-error', message: 'Anda belum diterima magang');
            return;
        }

        if ($today->lt(Carbon::parse($pengajuan->tgl_mulai)) ||
            $today->gt(Carbon::parse($pengajuan->tgl_selesai))) {

            session()->flash('error', 'Presensi hanya dapat dilakukan dalam periode magang.');
            $this->dispatch('toast-error', message: 'Presensi hanya dapat dilakukan dalam periode magang.');
            return;
        }

        if (Presensi::where('user_id', $user_id)
            ->where('tgl_presensi', $today)
            ->exists()) {

            session()->flash('error', 'Presensi hanya dapat dilakukan sekali dalam sehari.');
            $this->dispatch('toast-error', message: 'Presensi hanya dapat dilakukan sekali dalam sehari.');
            return;
        }

        return true;
    }

    public function hadir($user_id)
    {
        if (!$this->validatePresensi($user_id)) return;

        Presensi::create([
            'user_id' => $user_id,
            'tgl_presensi' => today(),
            'status' => 'hadir',
            'keterangan' => 'presensi hadir',
            'approval_status' => 'approved',
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_at' => now(),
        ]);
        session()->flash('success', 'Presensi hadir berhasil dicatat.');
        $this->dispatch('toast-success', message: 'Presensi hadir berhasil dicatat.');
    }

    public function alpha($user_id)
    {
        if (!$this->validatePresensi($user_id)) return;

        Presensi::create([
            'user_id' => $user_id,
            'tgl_presensi' => today(),
            'status' => 'alpha',
            'keterangan' => 'presensi alpha',
            'approval_status' => 'approved',
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_at' => now(),
        ]);

        session()->flash('success', 'Presensi alpha berhasil dicatat.');
        $this->dispatch('toast-success', message: 'Presensi alpha berhasil dicatat.');
    }

    public function approve($presensi_id)
    {
        Presensi::find($presensi_id)->update([
            'approval_status' => 'approved',
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_at' => now(),
        ]);
        session()->flash('success', 'Presensi disetujui.');
        $this->dispatch('toast-success', message: 'Presensi disetujui.');
    }

    public function reject()
    {
        $this->validate([
            'alasanPenolakan' => 'required|string|max:255'
        ]);

        Presensi::find($this->selectedPresensi)->update([
            'approval_status' => 'rejected',
            'alasan_penolakan' => $this->alasanPenolakan,
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_at' => now(),
        ]);

        $this->reset(['alasanPenolakan', 'selectedPresensi']);

        session()->flash('error', 'Presensi ditolak.');
        $this->dispatch('toast-error', message: 'Presensi ditolak.');
    }
}
