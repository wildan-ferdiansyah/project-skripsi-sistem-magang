<?php

namespace App\Livewire;

use App\Models\InstansiProfile;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
#[Title('Kelola Petugas  | E-Magang')]
class KelolaPetugas extends Component
{
    use WithFileUploads;
    public $email, $password, $is_active, $role;
    public $edit_id;
    public $search = '';
    public $nama_lengkap, $nip, $jabatan, $ttd;
    public $filterStatus = 0;
    public $unit_id;
    public $delete_id;
    public $isCreateModal = false, $isEditModal = false, $isConfirmDeleteModal = false;
    public function render()
    {
        $petugas = User::with('instansiProfile')
                ->whereIn('role', ['sekretariat', 'pembimbing', 'lurah'])
                ->when($this->search, function ($q) {
                        $q->whereHas('instansiProfile', function ($p) {
                        $p->where('nama_lengkap', 'like', "%{$this->search}%");
                        $p->orWhere('nip', 'like', "%{$this->search}%");
                });
            })
                ->when($this->filterStatus == 1, function ($query) {
                     $query->where('is_active', true);   
                })
                ->when($this->filterStatus == 2, function ($query) {
                    $query->where('is_active', false);
                })
                ->when($this->filterStatus == 3, function ($query) {
                    $query->onlyTrashed();
                })
        ->latest()->get();

        $units = Unit::all();

        return view('livewire.sekretariat.kelola-petugas', compact('petugas', 'units'));
    }

    public function showCreateModal() {
        $this->reset([
        'email',
        'password',
        'nama_lengkap',
        'nip',
        'jabatan',
        'ttd',
        'role',
        'unit_id'
     ]);
         $this->resetValidation();
        $this->isCreateModal = true;
    }

    public function hideModal() {
       $this->isCreateModal = false;
       $this->isEditModal = false;
       $this->isConfirmDeleteModal = false;
    }

    public function store() {

        $this->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:sekretariat,pembimbing,lurah',
            'nama_lengkap' => 'required|max:100',
            'nip' => 'nullable|max:50',
            'jabatan' => 'required|max:100',
            'ttd' => 'nullable',
            'unit_id' => 'nullable|exists:units,id',
        ]);

        $user = User::create([
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

       $path = null;
        if ($this->ttd) {
            $path = $this->ttd->store('ttd', 'public');
        }


        InstansiProfile::create([
            'user_id' => $user->id,
            'nama_lengkap' => $this->nama_lengkap,
            'nip' => $this->nip,
            'jabatan' => $this->jabatan,
            'ttd' => $path,
        ]);

        if ($this->role === 'pembimbing' && $this->unit_id) {
           Unit::where('id', $this->unit_id)
            ->update(['pembimbing_id' => $user->id]);
        }

        $this->hideModal();

        session()->flash('success', 'Petugas berhasil ditambahkan.');
        $this->dispatch('toast-success', message: 'Petugas berhasil ditambahkan.');
    }

    public function edit($id) {
        $this->isEditModal = true;

        $petugas = User::with('instansiProfile')->findOrFail($id);

        $this->edit_id = $petugas->id;
        $this->email = $petugas->email;
        $this->role = $petugas->role;
        $this->is_active = $petugas->is_active;

        $this->nama_lengkap = $petugas->instansiProfile->nama_lengkap ?? '';
        $this->nip = $petugas->instansiProfile->nip ?? '';
        $this->jabatan = $petugas->instansiProfile->jabatan ?? '';
        $this->ttd = null;

        if ($petugas->role === 'pembimbing') {
            $unit = Unit::where('pembimbing_id', $petugas->id)->first();
            $this->unit_id = $unit ? $unit->id : null;
        } else {
            $this->unit_id = null;
        }
    }

    public function update() {
        $user = User::with('instansiProfile')->findOrFail($this->edit_id);

        $this->validate([
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'role' => 'required|in:sekretariat,pembimbing,lurah',
            'nama_lengkap' => 'required|max:100',
            'nip' => 'nullable|max:50',
            'jabatan' => 'required|max:100',
            'ttd' => 'nullable|mimes:jpg,jpeg,png|max:2048',
            'unit_id' => 'nullable|exists:units,id',
        ]);

        $user->update([
            'email' => $this->email,
            'role'  => $this->role,
            'is_active' => $this->is_active
        ]);

        if ($this->password) {
            $user->update([
                'password' => Hash::make($this->password)
            ]);
        }

        
        $profile = $user->instansiProfile;

        $profile->nama_lengkap = $this->nama_lengkap;
        $profile->nip = $this->nip;
        $profile->jabatan = $this->jabatan;

        if ($this->ttd) {
            if ($profile->ttd && Storage::disk('public')->exists($profile->ttd)) {
                Storage::disk('public')->delete($profile->ttd);
            }
            $profile->ttd = $this->ttd->store('ttd', 'public');
        }

        $profile->save();

        if ($this->is_active == 0) {
            Unit::where('pembimbing_id', $user->id)
                ->update(['pembimbing_id' => null]);
        }

        if ($this->role !== 'pembimbing') {
            Unit::where('pembimbing_id', $user->id)
                ->update(['pembimbing_id' => null]);
        }


        if ($this->role === 'pembimbing' && $this->is_active == 1 && $this->unit_id) {
            Unit::where('pembimbing_id', $user->id)
                ->update(['pembimbing_id' => null]);

            Unit::where('id', $this->unit_id)
                ->update(['pembimbing_id' => $user->id]);
        }

        $this->hideModal();
        session()->flash('warning', 'Petugas berhasil diperbarui.');
        $this->dispatch('toast-warning', message: 'Petugas berhasil diperbarui.');
    }

    public function confirmDelete($id)
    {
        $this->delete_id = $id;
        $this->isConfirmDeleteModal = true;
    }

    public function delete()
    {
        $user = User::findOrFail($this->delete_id);

        Unit::where('pembimbing_id', $user->id)
            ->update(['pembimbing_id' => null]);

        $user->update(['is_active' => false]);
        $user->delete();

        $this->hideModal();

        session()->flash('error', 'Petugas berhasil dihapus (arsip)');
        $this->dispatch('toast-error', message: 'Petugas berhasil dihapus (arsip)');
    }

    public function restore($id)
    {
        $user = User::withTrashed()->findOrFail($id);

        $user->restore();
        $user->update(['is_active' => true]);

        session()->flash('info', 'Petugas berhasil dipulihkan.');
        $this->dispatch('toast-info', message: 'Petugas berhasil dipulihkan.');
    }


}
