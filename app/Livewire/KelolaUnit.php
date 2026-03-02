<?php

namespace App\Livewire;

use App\Models\Unit;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;


#[Title('Kelola Unit Admin | E-Magang')]
class KelolaUnit extends Component
{
    public $isCreateModal = false, $isEditModal = false, $isConfirmDeleteModal = false;
    public $delete_id;
    public $filterStatus = 0;
    public $nama_unit, $unit_id;
    public function render()
    {
        $units = Unit::with('pembimbing')
             ->when($this->filterStatus == 1, function ($query) {
            $query->onlyTrashed();
             })
            ->when($this->filterStatus == 0, function ($query) {
            
            })
            ->latest()
            ->get();
        return view('livewire.sekretariat.kelola-unit', compact('units'));
    }

     public function showCreateModal() {
        $this->reset();
        $this->isCreateModal = true;
    }

    public function hideModal() {

        $this->isCreateModal = false;
        $this->isEditModal = false;
        $this->isConfirmDeleteModal = false;
    }

    public function store() 
    {
         $this->nama_unit = trim($this->nama_unit);
        
         $this->validate([
            'nama_unit' => 'required|string|unique:units,nama_unit,NULL,id,deleted_at,NULL',
        ]);

        Unit::create([
            'nama_unit' => $this->nama_unit,
        ]);

        $this->hideModal();

        session()->flash('success', 'Unit berhasil ditambahkan.');
        $this->dispatch('toast-success', message: 'Unit berhasil ditambahkan.');
    }

    public function edit($id) {
         $this->isEditModal = true;

         $unit = Unit::findOrFail($id);
         $this->unit_id = $unit->id;
         $this->nama_unit = $unit->nama_unit;
    }

    public function update()
    {
        $this->validate([
            'nama_unit' => 'required|string|unique:units,nama_unit,'.$this->unit_id,
        ]);

        $unit = Unit::findOrFail($this->unit_id);
        $unit->update([
            'nama_unit' => $this->nama_unit
        ]);

        $this->isEditModal = false;
         session()->flash('warning', 'Unit berhasil Diperbarui.');
        $this->dispatch('toast-warning', message: 'Unit berhasil Diperbarui.');
    }

    // public function confirmDelete($id)
    // {
    //     $this->delete_id = $id;
    //     $this->isConfirmDeleteModal = true;
    // }

    // public function delete() {
    //     $unit = Unit::findOrFail($this->delete_id);    
    //     $unit->delete();

    //     $this->isConfirmDeleteModal = false;
    //     session()->flash('error', 'Unit berhasil dihapus (arsip).');
    //     $this->dispatch('toast-error', message: 'Unit berhasil dihapus (arsip).');
    // }

    // public function restore($id)
    // {
    //     $unit = Unit::withTrashed()->findOrFail($id);
    //     $unit->restore();

    //     session()->flash('info', 'Unit berhasil dipulihkan.');
    //     $this->dispatch('toast-info', message: 'Unit berhasil dipulihkan.');
        
    // }
}
