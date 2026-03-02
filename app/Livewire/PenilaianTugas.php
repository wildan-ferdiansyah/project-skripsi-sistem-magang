<?php

namespace App\Livewire;

use App\Models\TugasSubmission;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Penilaian Tugas | E-Magang')]
#[Layout('components.layouts.sidebar-pembimbing.pembimbing-layout')]
class PenilaianTugas extends Component
{
    public $selectedId;
    public $nilai;
    public $catatan;
    public $status;
    public $detailModal = false;
    public $detail = [];

    public $isModal = false;
    public $filterStatus = '';
    public $filterPeserta = '';
    public $filterTugas = '';

    public function render()
    {
        $pembimbing = Auth::user();

        $pesertaList = TugasSubmission::with('user.pesertaProfile')
        ->whereHas('user.pengajuan', function ($q) use ($pembimbing) {
            $q->where('unit_id', $pembimbing->unitDibimbing->id)
              ->where('status', 'diterima');
        })
            ->get()
            ->pluck('user.pesertaProfile.nama_lengkap', 'user_id')
            ->unique();
        
        $tugasList = TugasSubmission::with('tugas')
        ->whereHas('user.pengajuan', function ($q) use ($pembimbing) {
            $q->where('unit_id', $pembimbing->unitDibimbing->id)
              ->where('status', 'diterima');
        })
            ->get()
            ->pluck('tugas.judul', 'tugas_id')
            ->unique();

        $submissions = TugasSubmission::with(['user.pesertaProfile', 'tugas'])
            ->whereHas('user.pengajuan', function($q) use ($pembimbing){
                $q->where('unit_id', $pembimbing->unitDibimbing->id)
                  ->where('status', 'diterima');
            }) ->whereHas('tugas', function($q){
            $q->whereNull('deleted_at'); // Hanya tugas aktif
        })

            ->when($this->filterStatus, function ($q) {
                $q->where('status', $this->filterStatus);
             })
            ->when($this->filterPeserta, fn ($q) =>
                $q->where('user_id', $this->filterPeserta)
            )
            ->when($this->filterTugas, fn ($q) =>
                $q->where('tugas_id', $this->filterTugas)
            )
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.pembimbing.penilaian-tugas', compact('submissions', 'pesertaList', 'tugasList'));
    }

    public function openDetail($id)
    {
        $sub = TugasSubmission::with(['user.pesertaProfile', 'tugas'])->findOrFail($id);

        $this->selectedId = $sub->id;

        $this->detail = [
            'nama_lengkap'       => $sub->user->pesertaProfile->nama_lengkap ?? $sub->user->nama_lengkap,
            'judul'      => $sub->tugas->judul,
            'deskripsi'  => $sub->tugas->deskripsi,
            'tgl_deadline'   => $sub->tugas->tgl_deadline,
            'file_submission'       => $sub->file_submission,
            'deskripsi_pengerjaan' => $sub->deskripsi_pengerjaan,
            'status'     => $sub->status,
            'nilai'      => $sub->nilai,
            'catatan'    => $sub->catatan,
            'tgl_submit' => $sub->tgl_submit?->format('d-m-Y H:i'),
        ];

        $this->nilai   = $sub->nilai;
        $this->catatan = $sub->catatan;
        $this->status  = $sub->status;

        $this->detailModal = true;
    }

    public function closeDetail()
    {
        $this->detailModal = false;
    }


    public function openModal($id)
    {
        $submission = TugasSubmission::findOrFail($id);


        $this->selectedId = $submission->id;
        $this->nilai = $submission->nilai;
        $this->catatan = $submission->catatan;
        $this->status = $submission->status;

        $this->isModal = true;
        $this->detailModal = false;
    }

    public function closeModal()
    {
        $this->reset(['selectedId', 'nilai', 'catatan', 'status']); 
        $this->isModal = false;
    }

    public function store(): void
    {
        $this->validate([
           'status' => 'required|in:diterima,revisi',
            'nilai' => $this->status === 'diterima' 
                ? 'required|integer|min:0|max:100' 
                : 'nullable',
            'catatan' => $this->status === 'revisi'
                ? 'required|string|max:500'
                : 'nullable|string|max:500',
        ]);

        $submission = TugasSubmission::findOrFail($this->selectedId);
        if ($submission->tugas()->withoutTrashed()->doesntExist()) {
            session()->flash('error', 'Tugas sudah dihapus dan tidak bisa dinilai.');
            $this->dispatch('toast-warning', message: 'Tugas sudah dihapus dan tidak bisa dinilai.');
            $this->closeModal();
            return;
        }

        $submission->update([
            'nilai' => $this->status == 'diterima' ? $this->nilai : null,
            'status' => $this->status,
            'catatan' => $this->catatan,
            'dinilai_oleh' => Auth::id(),
            'dinilai_at' => now(),
        ]);

        $this->closeModal();

        if ($this->status === 'revisi') {
            session()->flash('warning', 'Tugas telah diberi revisi.');
            $this->dispatch('toast-warning', message: 'Tugas telah diberi revisi.');
        } else {
            session()->flash('success', 'Tugas berhasil dinilai.');
            $this->dispatch('toast-success', message: 'Tugas berhasil dinilai.');
        }
    }

    public function updatedStatus($value)
    {
        if ($value === 'revisi') {
            $this->nilai = null;
        }
    }
}
