<?php

namespace App\Livewire;

use App\Models\Tugas;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Kelola Tugas Peserta | E-Magang')]
#[Layout('components.layouts.sidebar-pembimbing.pembimbing-layout')]
class KelolaTugas extends Component
{
   public $judul, $deskripsi, $tgl_deadline;
    public $edit_id, $delete_id;

    public $isCreateModal = false;
    public $isEditModal = false;
    public $isConfirmDeleteModal = false;

    public $filterDeadline = '';
    public $filterBulan = '';
    public $filterTahun = '';
    public $filterStatus = 0;

   public function render()
    {
        $pembimbing = Auth::user();
        $today = Carbon::today()->toDateString();

        $query = Tugas::query()
            ->when($this->filterStatus == 1, fn($q) => $q->onlyTrashed())
            ->when($this->filterStatus == 0, fn($q) => $q)
            ->where('pembimbing_id', $pembimbing->id)
            ->where('unit_id', $pembimbing->unitDibimbing->id);

        if ($this->filterDeadline === 'belum_deadline') {
            $query->where('tgl_deadline', '>', $today);
        } elseif ($this->filterDeadline === 'lewat_deadline') {
            $query->where('tgl_deadline', '<', $today);
        } elseif ($this->filterDeadline === 'hari_ini') {
            $query->where('tgl_deadline', $today);
        }

        if ($this->filterBulan) {
            $query->whereMonth('created_at', $this->filterBulan);
        }

        if ($this->filterTahun) {
            $query->whereYear('created_at', $this->filterTahun);
        }

        $tugas = $query->latest()->get();

        $tahunList = Tugas::selectRaw("YEAR(created_at) AS tahun")
            ->distinct()
            ->pluck('tahun');

        return view('livewire.pembimbing.kelola-tugas', compact('tugas', 'tahunList'));
    }


    public function hideModal()
    {
        $this->isCreateModal = false;
        $this->isEditModal = false;
        $this->isConfirmDeleteModal = false;
    }

    public function showCreateModal()
    {
        $this->reset(['judul', 'deskripsi', 'tgl_deadline']);
        $this->isCreateModal = true;
    }

    public function store()
    {
        $this->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tgl_deadline' => 'nullable|date|after_or_equal:today',
        ]);

        $pembimbing = Auth::user();

        Tugas::create([
            'pembimbing_id' => $pembimbing->id,
            'unit_id'       => $pembimbing->unitDibimbing->id,
            'judul'         => $this->judul,
            'deskripsi'     => $this->deskripsi,
            'tgl_deadline'  => $this->tgl_deadline,
        ]);

        $this->hideModal();

        session()->flash('success', 'Tugas berhasil ditambahkan.');
        $this->dispatch('toast-success', message: 'Tugas berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $tugas = Tugas::findOrFail($id);

        $this->edit_id = $tugas->id;
        $this->judul   = $tugas->judul;
        $this->deskripsi = $tugas->deskripsi;
        $this->tgl_deadline = $tugas->tgl_deadline;

        $this->isEditModal = true;
    }

    public function update()
    {
        $this->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tgl_deadline' => 'nullable|date|after_or_equal:today',
        ]);

        Tugas::findOrFail($this->edit_id)
            ->update([
                'judul'        => $this->judul,
                'deskripsi'    => $this->deskripsi,
                'tgl_deadline' => $this->tgl_deadline,
            ]);

        $this->hideModal();

        session()->flash('warning', 'Tugas berhasil diperbarui.');
        $this->dispatch('toast-warning', message: 'Tugas berhasil diperbarui.');
    }

    public function confirmDelete($id)
    {
        $this->delete_id = $id;
        $this->isConfirmDeleteModal = true;
    }

    public function delete()
    {
        Tugas::findOrFail($this->delete_id)->delete();

        $this->hideModal();

        session()->flash('error', 'Tugas berhasil dihapus.');
        $this->dispatch('toast-error', message: 'Tugas berhasil dihapus.');
    }

     public function restore($id)
    {   
        $tugas = Tugas::withTrashed()->findOrFail($id);
        $tugas->restore();

        session()->flash('info', 'Tugas berhasil dipulihkan.');
        $this->dispatch('toast-info', message: 'Tugas berhasil dipulihkan.');
    }
}
