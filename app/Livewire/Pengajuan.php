<?php

namespace App\Livewire;

use App\Models\Pengajuan as ModelsPengajuan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.user.user-dashboard')]
#[Title('Pengajuan Dokumen | E-Magang')]
class Pengajuan extends Component
{
    use WithFileUploads;
    public $tgl_mulai, $tgl_selesai, $surat_pengantar;
    public $pengajuan_id;
    public $surat_pengantar_lama;
    public $isEditModal = false, $isCreateModal = false;

   
    public function render()
    {   
        $pengajuan = ModelsPengajuan::with('unit')
                    ->where('user_id', Auth::id())
                    ->latest()
                    ->get();
        return view('livewire.peserta.pengajuan', compact('pengajuan'));
    }

    public function showCreateModal() {
        $this->reset([
        'surat_pengantar',
        'tgl_mulai',
        'tgl_selesai',
     ]);
        $this->resetValidation();
        $this->isCreateModal = true;
    }

    public function hideModal() {
       $this->isCreateModal = false;
       $this->isEditModal = false;
    }

    public function store() {
        $this->validate([
            'surat_pengantar' => 'required|mimes:pdf|max:2048',
            'tgl_mulai'       => 'required|date',
            'tgl_selesai'     => 'required|date|after_or_equal:tgl_mulai',
         ]);

        $pengajuanAktif = ModelsPengajuan::where('user_id', Auth::id())
                                    ->whereIn('status', ['menunggu', 'diterima'])  
                                    ->first();  
         if ($pengajuanAktif) {
            session()->flash('error', 'Anda masih memiliki pengajuan aktif');
            $this->dispatch('toast-error', message: 'Anda masih memiliki pengajuan aktif');
            return $this->hideModal();
        }

        $overlap = ModelsPengajuan::where('user_id', Auth::id())
            ->where('status', 'diterima')
            ->where(function ($query) {
                $query->whereDate('tgl_mulai', '<=', $this->tgl_selesai)
                    ->whereDate('tgl_selesai', '>=', $this->tgl_mulai);
            })
            ->exists();

        if ($overlap) {
            session()->flash('error', 'Periode magang bertabrakan dengan periode sebelumnya.');
            $this->dispatch('toast-error', message: 'Periode magang bertabrakan dengan periode sebelumnya.');
            return $this->hideModal();
        }

        $path = $this->surat_pengantar->store('surat_pengantar', 'public');

        ModelsPengajuan::create([
            'user_id' => Auth::id(),
            'surat_pengantar' => $path,
            'status' => 'menunggu',
            'tgl_pengajuan' => now(),
            'tgl_mulai' => $this->tgl_mulai,
            'tgl_selesai' => $this->tgl_selesai
        ]);

        $this->hideModal();

        session()->flash('success', 'Pengajuan berhasil ditambahkan.');
        $this->dispatch('toast-success', message: 'Pengajuan berhasil ditambahkan.');
    
    }

    public function edit($id) {
        $pengajuan = ModelsPengajuan::findOrFail($id);

        $this->pengajuan_id = $pengajuan->id;
        $this->tgl_mulai = $pengajuan->tgl_mulai;
        $this->tgl_selesai = $pengajuan->tgl_selesai;
        $this->surat_pengantar_lama = $pengajuan->surat_pengantar;

        $this->isEditModal = true;
    }

    public function update() {
         $this->validate([
            'tgl_mulai'   => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'surat_pengantar' => 'nullable|mimes:pdf|max:2048'
        ]);
        $pengajuan = ModelsPengajuan::findOrFail($this->pengajuan_id);

        if ($pengajuan->status != 'menunggu') {
            $this->hideModal();
            session()->flash('error', 'Pengajuan tidak dapat diedit karena sudah diverifikasi.');
            $this->dispatch('toast-error', message: 'Pengajuan tidak dapat diedit karena sudah diverifikasi.');
            return;
        }

        $overlap = ModelsPengajuan::where('user_id', Auth::id())
            ->where('id', '!=', $pengajuan->id)
            ->where('status', 'diterima')
            ->where(function ($query) {
                $query->whereDate('tgl_mulai', '<=', $this->tgl_selesai)
                    ->whereDate('tgl_selesai', '>=', $this->tgl_mulai);
            })
            ->exists();

        if ($overlap) {
            session()->flash('error', 'Periode magang bertabrakan dengan periode sebelumnya.');
            $this->dispatch('toast-error', message: 'Periode magang bertabrakan dengan periode sebelumnya.');
            return $this->hideModal();
        }

        if ($this->surat_pengantar) {
            if ($this->surat_pengantar_lama && Storage::disk('public')->exists($this->surat_pengantar_lama)) {
                Storage::disk('public')->delete($this->surat_pengantar_lama);
            }

            $path = $this->surat_pengantar->store('surat_pengantar', 'public');
            $pengajuan->surat_pengantar = $path;
        }

        $pengajuan->tgl_mulai   = $this->tgl_mulai;
        $pengajuan->tgl_selesai = $this->tgl_selesai;

        $pengajuan->save();

        $this->hideModal();

        session()->flash('warning', 'Pengajuan berhasil diperbarui.');
        $this->dispatch('toast-warning', message: 'Pengajuan berhasil diperbarui.');        
    }

    
    
}
