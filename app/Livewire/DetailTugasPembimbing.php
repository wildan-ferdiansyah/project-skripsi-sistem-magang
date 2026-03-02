<?php

namespace App\Livewire;

use App\Models\TugasSubmission;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Detail Tugas Pembimbing | E-Magang')]
#[Layout('components.layouts.sidebar-pembimbing.pembimbing-layout')]
class DetailTugasPembimbing extends Component
{
    public $submissionId;
    public $submission;

    public $nilai;
    public $catatan;

    public $detailModal = false;

    protected $rules = [
        'nilai'   => 'nullable|integer|min:0|max:100',
        'catatan' => 'nullable|string|max:500',
    ];
    
    
    public function render()
    {
        return view('livewire.pembimbing.detail-tugas-pembimbing');
    }

    public function showDetail($id)
    {
        $this->submissionId = $id;
        $this->submission = TugasSubmission::with(['user.pesertaProfile', 'tugas'])
            ->findOrFail($id);

        $this->nilai   = $this->submission->nilai;
        $this->catatan = $this->submission->catatan;

        $this->detailModal = true;
    }

    public function closeDetail()
    {
        $this->detailModal = false;
    }

    public function beriNilai()
    {
        $this->validate();

        $this->submission->update([
            'nilai'       => $this->nilai,
            'catatan'     => $this->catatan,
            'status'      => 'diterima',
            'dinilai_oleh'=> Auth::id(),
            'dinilai_at'  => now(),
        ]);

        session()->flash('success', 'Tugas berhasil dinilai.');
        $this->dispatch('toast-success', message: 'Tugas berhasil dinilai.');

        $this->closeDetail();
    }

    public function kirimRevisi()
    {
        $this->validate([
            'catatan' => 'required|string|max:500',
        ]);

        $this->submission->update([
            'status'  => 'revisi',
            'catatan' => $this->catatan,
        ]);

        session()->flash('info', 'Tugas dikembalikan untuk revisi.');
        $this->dispatch('toast-info', message: 'Tugas dikembalikan untuk revisi.');

        $this->closeDetail();
    }
}
