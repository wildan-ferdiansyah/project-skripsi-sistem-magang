<?php

namespace App\Livewire;

use App\Models\HariLibur;
use App\Models\Jurnal;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.user.user-dashboard')]
#[Title('Jurnal Kegiatan | E-Magang')]
class JurnalPeserta extends Component
{
    public $kegiatan;
    public $edit_id;
    public $showModal = false;
    public $editMode = false;
    public $limit = 10;
    public $hasMore = false;
    public function render()
    {
        $user = Auth::user();

        $total = Jurnal::where('user_id', $user->id)->count();

        $jurnal = Jurnal::where('user_id', $user->id)
            ->latest('tgl_jurnal')
            ->take($this->limit)
            ->get();

        $this->hasMore = $total > $this->limit;
        return view('livewire.peserta.jurnal-peserta', compact('jurnal'));
    }

    public function store()
    {

        $this->validate([
            'kegiatan' => 'required',
        ]);

        $user = Auth::user();
        $today = Carbon::today();

        $pengajuan = $user->pengajuan()
            ->where('status', 'diterima')
            ->whereDate('tgl_mulai', '<=', $today)
            ->whereDate('tgl_selesai', '>=', $today)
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
            $this->reset(['kegiatan']);

            session()->flash('error', 'Jurnal hanya dapat dilakukan dalam periode magang (' . 
                Carbon::parse($tglMulai)->format('d/m/Y') . ' - ' . 
                Carbon::parse($tglSelesai)->format('d/m/Y') . ').');
            $this->dispatch('toast-error', message: 'Jurnal hanya dapat dilakukan dalam periode magang.');
            return;
        }

        if ($today->isWeekend()) {
            $this->reset(['status', 'keterangan', 'surat_pendukung']);
            session()->flash('error', 'Hari ini adalah hari libur (Sabtu/Minggu).');
            $this->dispatch('toast-error', message: 'Hari ini adalah hari libur (Sabtu/Minggu).');
            return;
        }

        if (HariLibur::where('tanggal', $today)->exists()) {    
            $this->closeModal();
            $this->reset(['status', 'keterangan', 'surat_pendukung']);
            session()->flash('error', 'Hari ini adalah hari libur nasional.');
            $this->dispatch('toast-error', message: 'Hari ini adalah hari libur nasional.');
            return;
        }

        if (!$this->editMode) {
            if (
                Jurnal::where('user_id', $user->id)
                    ->whereDate('tgl_jurnal', $today)
                    ->exists()
            ) {
                $this->closeModal();
                session()->flash('error', 'Anda sudah mengisi jurnal hari ini.');
                $this->dispatch('toast-error', message: 'Anda sudah mengisi jurnal hari ini.');
                return;
            }
        }

        if ($this->editMode) {

            $jurnal = Jurnal::findOrFail($this->edit_id);

            if ($jurnal->approval_status === 'approved') {
                session()->flash('error', 'Jurnal yang sudah disetujui tidak dapat diedit.');
                $this->dispatch('toast-error', message: 'Jurnal yang sudah disetujui tidak dapat diedit.');
                return;
            }

            $jurnal->update([
                'kegiatan' => $this->kegiatan
            ]);

        } else {

            Jurnal::create([
                'user_id' => $user->id,
                'tgl_jurnal' => now()->format('Y-m-d'),
                'kegiatan' => $this->kegiatan,
                'approval_status' => 'pending',
            ]);
        }

        $this->closeModal();
        session()->flash('success', 'Jurnal berhasil disimpan.');
        $this->dispatch('toast-success', message: 'Jurnal berhasil disimpan.');
    }

    public function openModal()
    {
        $this->reset(['kegiatan', 'edit_id']);
        $this->editMode = false;
        $this->showModal = true;
    }

    public function openEdit($id)
    {
        $jurnal = Jurnal::findOrFail($id);

        if ($jurnal->approval_status === 'approved') {
            session()->flash('error', 'Jurnal yang sudah disetujui tidak bisa diedit.');
            $this->dispatch('toast-error', message: 'Jurnal yang sudah disetujui tidak bisa diedit.');
            return;
        }

        $this->editMode = true;
        $this->edit_id = $jurnal->id;
        $this->kegiatan = $jurnal->kegiatan;

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function loadMore()
    {
        $this->limit += 10;
    }
}
