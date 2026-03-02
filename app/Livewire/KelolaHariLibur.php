<?php

namespace App\Livewire;

use App\Models\HariLibur;
use Livewire\Attributes\Title;
use Livewire\Component;


#[Title('Kelola Hari Libur  | E-Magang')]

class KelolaHariLibur extends Component
{

    public $tanggal, $keterangan, $edit_id, $delete_id;
    public $filterStatus = 0;

    public $isCreateModal = false, $isEditModal = false, $isConfirmDeleteModal = false;
    public function render()
    {
        $hari_libur = HariLibur::orderBy('tanggal', 'desc')
             ->when($this->filterStatus == 1, function ($query) {
            $query->onlyTrashed();
             })
            ->when($this->filterStatus == 0, function ($query) {
            
            })
            ->latest()
            ->get();
        return view('livewire.sekretariat.kelola-hari-libur', compact('hari_libur'));
    }

    public function hideModal()
    {
        $this->isCreateModal = false;
        $this->isEditModal = false;
        $this->isConfirmDeleteModal = false;
    }

    public function showCreateModal() {
        $this->reset();
        $this->isCreateModal = true;
    }

    public function store() 
    {
        $this->validate([
            'tanggal' => 'required|date|unique:hari_libur,tanggal',
            'keterangan' => 'required',
        ]);

        HariLibur::create([
            'tanggal' => $this->tanggal,
            'keterangan' => $this->keterangan
        ]);

        $this->hideModal();

        session()->flash('success', 'Hari Libur berhasil ditambahkan.');
        $this->dispatch('toast-success', message: 'Hari Libur berhasil ditambahkan.');
        
        $this->reset(['tanggal', 'keterangan']);
    }

    public function edit($id) 
    {
        $this->isEditModal = true;
        $hari_libur = HariLibur::findOrFail($id);

        $this->edit_id = $hari_libur->id;
        $this->tanggal = $hari_libur->tanggal;
        $this->keterangan = $hari_libur->keterangan;

        
    }

    public function update()
    {
        $this->validate([
            'tanggal' => 'required|date|unique:hari_libur,tanggal,' . $this->edit_id,
            'keterangan' => 'required',
        ]);

        $hari_libur = HariLibur::findOrFail($this->edit_id);

        $hari_libur->update([
            'tanggal' => $this->tanggal,
            'keterangan' => $this->keterangan
        ]);

        $this->hideModal();

        session()->flash('warning', 'Hari Libur berhasil diperbarui.');
        $this->dispatch('toast-warning', message: 'Hari Libur berhasil diperbarui.');
        
        $this->reset(['tanggal', 'keterangan']);
    }

    public function confirmDelete($id)
    {
        $this->delete_id = $id;
        $this->isConfirmDeleteModal = true;
    }

    public function delete()
    {
        $hari_libur = HariLibur::findOrFail($this->delete_id);
        $hari_libur->delete();

        $this->hideModal();

        session()->flash('error', 'Hari Libur berhasil dihapus (arsip).');
        $this->dispatch('toast-error', message: 'Hari Libur berhasil dihapus (arsip).');
    }

    public function restore($id)
    {   
        $hari_libur = HariLibur::withTrashed()->findOrFail($id);
        $hari_libur->restore();

        session()->flash('info', 'Hari Libur berhasil dipulihkan.');
        $this->dispatch('toast-info', message: 'Hari Libur berhasil dipulihkan.');
    }

}
