<?php

namespace App\Livewire;

use App\Models\Pengajuan;
use App\Models\Unit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Kelola Pengajuan | E-Magang')]
class KelolaPengajuan extends Component
{
    use WithFileUploads;

    public $search = '', $filterStatus = 'menunggu';
    public $verif_id, $tgl_diterima, $status, $surat_pengantar, $keterangan, $surat_balasan, $tgl_mulai, $tgl_selesai;
    public $surat_balasan_lama, $unit_id;
    public $pengajuan_id;
    public $edit_id, $edit_tgl_mulai, $edit_tgl_selesai;
    public $deleted_id;
    public $isVerifyModal = false, $isEditModal = false;
    public function render()
    {
        $pengajuan = Pengajuan::with(['user.pesertaProfile', 'unit'])
        ->when($this->search, function ($query) {
            $query->whereHas('user.pesertaProfile', function ($q) {
                $q->where('nama_lengkap', 'like', "%{$this->search}%");
            });
        })
        ->when($this->filterStatus === 'menunggu' 
            || $this->filterStatus === 'diterima'
            || $this->filterStatus === 'verifikasi' 
            || $this->filterStatus === 'ditolak',
            function ($query) {
                $query->where('status', $this->filterStatus);
            }
        )
        ->latest()
        ->get();

        $units = Unit::all(); 

        return view('livewire.sekretariat.kelola-pengajuan', compact('pengajuan', 'units'));
    }

    public function hideModal()
    {
       $this->isVerifyModal = false;
    }


    public function verify($id)
    {
        $pengajuan = Pengajuan::with('unit')->findOrFail($id);

        $this->verif_id = $pengajuan->id;
        $this->status = $pengajuan->status;
        $this->keterangan = $pengajuan->keterangan;
        $this->tgl_diterima = $pengajuan->tgl_diterima;
        $this->unit_id = $pengajuan->unit_id;

        $this->tgl_mulai = $pengajuan->tgl_mulai;
        $this->tgl_selesai = $pengajuan->tgl_selesai;

        $this->surat_balasan = null;
        $this->surat_balasan_lama = $pengajuan->surat_balasan;

        $this->isVerifyModal = true;
    }

    public function update() 
    {
        $pengajuan = Pengajuan::findOrFail($this->verif_id);

        $this->validate([
            'status'        => 'required|in:verifikasi,ditolak',
            'keterangan'    => 'nullable|string',
            'tgl_diterima'  => 'nullable|date',
            'unit_id'       => 'nullable|exists:units,id',
            'surat_balasan' => 'required|file|mimes:pdf,doc,docx|max:4096',
        ]);

        if($this->surat_balasan) {
            $path = $this->surat_balasan->store('surat_balasan', 'public');
        }

        $pengajuan->status        = $this->status;
        $pengajuan->keterangan    = $this->keterangan;
        $pengajuan->tgl_diterima  = $this->tgl_diterima;
        $pengajuan->surat_balasan = $path ?? $this->surat_balasan_lama;
        $pengajuan->tgl_mulai = $this->tgl_mulai;
        $pengajuan->tgl_selesai = $this->tgl_selesai;

        $pengajuan->unit_id = $this->status == 'verifikasi' ? $this->unit_id : null;

        if ($this->status == 'verifikasi') {
            $pengajuan->diverifikasi_oleh = Auth::id(); 
            $pengajuan->verifikasi_at   = now();
        }

        $pengajuan->save();

        $this->hideModal();

        session()->flash('success', 'Pengajuan berhasil diverifikasi.');
        $this->dispatch('toast-success', message: 'Pengajuan berhasil diverifikasi.');
    }

    public function hideEditModal()
    {
        $this->isEditModal = false;
        $this->reset(['edit_id', 'edit_tgl_mulai', 'edit_tgl_selesai']);
    }

    public function edit($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        $this->edit_id = $pengajuan->id;
        if ($pengajuan->tgl_mulai) {
            $date = \Carbon\Carbon::parse($pengajuan->tgl_mulai);
            $this->edit_tgl_mulai = $date->format('Y-m-d');
        }
        
        if ($pengajuan->tgl_selesai) {
            $date = \Carbon\Carbon::parse($pengajuan->tgl_selesai);
            $this->edit_tgl_selesai = $date->format('Y-m-d');
        }

        $this->isEditModal = true;
    }

    public function updateTanggal()
    {
        $this->validate([
            'edit_tgl_mulai'   => 'required|date',
            'edit_tgl_selesai' => 'required|date|after_or_equal:edit_tgl_mulai',
        ]);

        $pengajuan = Pengajuan::findOrFail($this->edit_id);
        $pengajuan->tgl_mulai = $this->edit_tgl_mulai;
        $pengajuan->tgl_selesai = $this->edit_tgl_selesai;
        $pengajuan->save();

        $this->hideEditModal();

        session()->flash('warning', 'Tanggal magang berhasil diperbarui.');
        $this->dispatch('toast-warning', message: 'Tanggal magang berhasil diperbarui.');
    }
 

}
