<?php

namespace App\Livewire;

use App\Models\Jurnal;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Verifikasi Jurnal | E-Magang')]
#[Layout('components.layouts.sidebar-pembimbing.pembimbing-layout')]
class VerifikasiJurnal extends Component
{
   public $filterStatus = 'pending';

    public function render()
    {
        $pembimbing = Auth::user();
        $today = Carbon::today()->toDateString();

        $jurnal = Jurnal::with(['user.pesertaProfile'])
            ->where('tgl_jurnal', $today) 
            ->whereHas('user.pengajuan', function ($q) use ($pembimbing) {
                $q->where('unit_id', $pembimbing->unitDibimbing->id)
                  ->where('status', 'diterima');
            })
            ->when($this->filterStatus != '', function ($q) {
                $q->where('approval_status', $this->filterStatus);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.pembimbing.verifikasi-jurnal', compact('jurnal'));
    }

    public function approve($id)
    {
        $jurnal = Jurnal::findOrFail($id);

        if ($jurnal->approval_status !== 'pending') {
            session()->flash('error', 'Jurnal sudah diverifikasi.');
            $this->dispatch('toast-error', message: 'Jurnal sudah diverifikasi.');
            return;
        }

        $pengajuan = $jurnal->user->pengajuan()->where('status', 'diterima')->first();
        $tanggal = Carbon::parse($jurnal->tgl_jurnal);

        if ($tanggal->lt(Carbon::parse($pengajuan->tgl_mulai)) ||
            $tanggal->gt(Carbon::parse($pengajuan->tgl_selesai))) {

            session()->flash('error', 'Tanggal jurnal di luar periode magang.');
            $this->dispatch('toast-error', message: 'Tanggal jurnal di luar periode magang.');
            return;
        }

        $jurnal->update([
            'approval_status' => 'approved',
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_at' => now(),
        ]);

        session()->flash('success', 'Jurnal disetujui.');
        $this->dispatch('toast-success', message: 'Jurnal disetujui.');
    }

    public function reject($id)
    {
        $jurnal = Jurnal::findOrFail($id);

        if ($jurnal->approval_status !== 'pending') {
            session()->flash('error', 'Jurnal sudah diverifikasi.');
            $this->dispatch('toast-error', message: 'Jurnal sudah diverifikasi.');
            return;
        }

        $jurnal->update([
            'approval_status' => 'rejected',
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_at' => now(),
        ]);

        session()->flash('success', 'Jurnal ditolak.');
        $this->dispatch('toast-success', message: 'Jurnal ditolak.');
    }
}
