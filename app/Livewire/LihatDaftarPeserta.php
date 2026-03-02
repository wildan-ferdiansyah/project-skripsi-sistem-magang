<?php

namespace App\Livewire;

use App\Models\Pengajuan;
use App\Models\Unit;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Lihat Daftar Peserta | E-Magang')]
#[Layout('components.layouts.sidebar-lurah.lurah-layout')]
class LihatDaftarPeserta extends Component
{
    public $search = '';
    public $filterUnit = '';
    public $filterBulan = '';
    public $filterTahun = '';
    public function render()
    {
        $query = Pengajuan::with(['user.pesertaProfile', 'unit'])
            ->where('status', 'diterima');

        if ($this->search) {
            $query->whereHas('user.pesertaProfile', function ($q) {
                $q->where('nama_lengkap', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filterUnit) {
            $query->where('unit_id', $this->filterUnit);
        }

        if ($this->filterBulan) {
            $query->whereMonth('tgl_mulai', $this->filterBulan);
        }

        if ($this->filterTahun) {
            $query->whereYear('tgl_mulai', $this->filterTahun);
        }

        $peserta = $query->latest()->get();

        $unitList = Unit::orderBy('nama_unit')->get();

        $tahunList = Pengajuan::selectRaw('YEAR(tgl_mulai) as tahun')
            ->where('status', 'diterima')
            ->distinct()
            ->pluck('tahun');
            
        return view('livewire.lurah.lihat-daftar-peserta', compact('peserta', 'unitList', 'tahunList'));
    }
}
