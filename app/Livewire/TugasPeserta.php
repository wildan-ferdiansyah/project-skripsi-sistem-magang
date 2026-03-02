<?php

namespace App\Livewire;

use App\Models\Tugas;
use App\Models\TugasSubmission;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.user.user-dashboard')]
#[Title('Upload Tugas Peserta | E-Magang')]
class TugasPeserta extends Component
{
    use WithFileUploads;

    public $file_submission;
    public $selectedTugas;
    public $deskripsi_pengerjaan;
    public $showModal = false;

    public $detailModal = false;
    public $detail = [];
    public function render()
    {
        $user = Auth::user();

        $today = now()->toDateString();

        $pengajuanDiterima = $user->pengajuan()
            ->where('status','diterima')
            ->whereDate('tgl_mulai','<=',$today)
            ->whereDate('tgl_selesai','>=',$today)
            ->first();

        $tugas = Tugas::withoutTrashed()
                ->where('unit_id', $pengajuanDiterima?->unit_id)
                ->latest()
                ->get();

        $submission = TugasSubmission::where('user_id', $user->id)->get();


        return view('livewire.peserta.tugas-peserta', compact('tugas', 'submission'));
    }

    public function openModal($tugasId)
    {
        $this->selectedTugas = $tugasId;
        $this->reset(['file_submission', 'deskripsi_pengerjaan']);
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->reset(['file_submission', 'deskripsi_pengerjaan']);
        $this->showModal = false;
    }

    public function store()
    {
        $this->validate([
            'file_submission' => 'required|mimes:pdf|max:5120', 
            'deskripsi_pengerjaan' => 'nullable|string|max:1000',
        ]);

        if (!$this->file_submission && !$this->deskripsi_pengerjaan) {
            session()->flash('error', 'Harap serahkan tugas berupa file atau deskripsi pengerjaan.');
            $this->dispatch('toast-error', message: 'Harap serahkan tugas berupa file atau deskripsi pengerjaan.');
            return;
        }

        $existing = TugasSubmission::where('user_id', Auth::id())
            ->where('tugas_id', $this->selectedTugas)
            ->first();

        $dataToSave = [
            'tugas_id' => $this->selectedTugas,
            'user_id'  => Auth::id(),
            'deskripsi_pengerjaan' => $this->deskripsi_pengerjaan,
            'status' => 'diserahkan',
            'tgl_submit' => now(),
        ];

        if ($this->file_submission) {
            $dataToSave['file_submission'] = $this->file_submission->store('tugas', 'public');
        }

        if (!$existing) {
            TugasSubmission::create($dataToSave);
        } 
        else {
            if ($existing->status !== 'revisi') {
                session()->flash('error', 'Anda tidak dapat mengupload ulang tugas ini.');
                $this->dispatch('toast-error', message: 'Anda tidak dapat mengupload ulang tugas ini.');
                return;
            }

            $updateData = [
                'deskripsi_pengerjaan' => $this->deskripsi_pengerjaan,
                'status' => 'diserahkan',
                'catatan' => null,
                'tgl_submit' => now(),
            ];

            if ($this->file_submission) {
                $updateData['file_submission'] = $this->file_submission->store('tugas', 'public');
            }

            $existing->update($updateData);
        }

        $this->closeModal();

        session()->flash('success', 'Tugas berhasil diserahkan.');
        $this->dispatch('toast-success', message: 'Tugas berhasil diserahkan.');
    }

    public function showDetail($tugasId)
    {
        $tugas = Tugas::findOrFail($tugasId);

        $submission = TugasSubmission::where('tugas_id', $tugasId)
            ->where('user_id', Auth::id())
            ->first();

        $this->detail = [
            'judul'     => $tugas->judul,
            'deskripsi' => $tugas->deskripsi,
            'deadline'  => $tugas->tgl_deadline,
            'status'    => $submission->status ?? 'belum upload',
            'file_submission'      => $submission->file_submission ?? null,
            'deskripsi_pengerjaan' => $submission->deskripsi_pengerjaan ?? null,
            'catatan'   => $submission->catatan ?? null,
            'nilai'     => $submission->nilai ?? null,
            'tgl_submit' => $submission?->tgl_submit?->format('d-m-Y H:i'),
        ];

        $this->detailModal = true;
    }

    public function closeDetail()
    {
        $this->detailModal = false;
    }
}
