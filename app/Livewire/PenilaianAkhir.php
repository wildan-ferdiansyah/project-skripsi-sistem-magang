<?php

namespace App\Livewire;

use App\Models\InstansiProfile;
use App\Models\Pengajuan;
use App\Models\PenilaianAkhir as ModelsPenilaianAkhir;
use App\Services\NilaiAkhirServices;
use App\Services\PresensiServices;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Penilaian Akhir | E-Magang')]
#[Layout('components.layouts.sidebar-pembimbing.pembimbing-layout')]
class PenilaianAkhir extends Component
{
    
    public $filterPeserta = '';
    public $pesertaList = [];

    public $isModal = false;

    public $user_id;
    public $pengajuan_id;

    public $nilai_presensi;
    public $nilai_tugas;
    public $nilai_jurnal;
    public $nilai_komunikasi;
    public $nilai_etika;
    public $total;
    public $predikat;

    protected $rules = [
        'nilai_jurnal' => 'required|numeric|min:0|max:100',
        'nilai_komunikasi' => 'required|numeric|min:0|max:100',
        'nilai_etika' => 'required|numeric|min:0|max:100',
    ];

    public function mount()
    {
        $this->pesertaList = Pengajuan::with('user.pesertaProfile')
            ->where('status', 'diterima')
            ->whereHas('unit', fn ($q) =>
                $q->where('pembimbing_id', Auth::id())
            )
            ->get()
            ->pluck('user.pesertaProfile.nama_lengkap', 'user_id');
    }

    public function openModal($userId)
    {
        $pengajuan = Pengajuan::where('user_id', $userId)
            ->where('status', 'diterima')
            ->firstOrFail();

        $this->user_id = $userId;
        $this->pengajuan_id = $pengajuan->id;

        $this->nilai_presensi = app(PresensiServices::class)
            ->hitungPresensi($pengajuan);

        $this->nilai_tugas = app(NilaiAkhirServices::class)
            ->rataRataTugasPeserta($userId);

        $penilaian = ModelsPenilaianAkhir::where('user_id', $userId)
            ->where('pengajuan_id', $pengajuan->id)
            ->first();

        if ($penilaian) {
            $this->nilai_jurnal = $penilaian->nilai_jurnal;
            $this->nilai_komunikasi = $penilaian->nilai_komunikasi;
            $this->nilai_etika = $penilaian->nilai_etika;
            $this->total = $penilaian->total;
            $this->predikat = $penilaian->predikat;
        } else {
            $this->hitungTotal();
        }

        $this->isModal = true;
    }

    public function updated($property)
    {
        if (in_array($property, [
            'nilai_jurnal',
            'nilai_komunikasi',
            'nilai_etika'
        ])) {
            $this->hitungTotal();
        }
    }

    private function hitungTotal()
    {
        if (
            $this->nilai_jurnal === null ||
            $this->nilai_komunikasi === null ||
            $this->nilai_etika === null
        ) return;

        $this->total = round(
            ($this->nilai_presensi * 0.3) +
            ($this->nilai_tugas * 0.3) +
            ($this->nilai_jurnal * 0.2) +
            ($this->nilai_komunikasi * 0.1) +
            ($this->nilai_etika * 0.1),
            2
        );

        $this->predikat = match (true) {
            $this->total >= 85 => 'A',
            $this->total >= 75 => 'B',
            $this->total >= 65 => 'C',
            default => 'D',
        };
    }

    public function store()
    {
        $this->validate();

        $statusDisahkan = ModelsPenilaianAkhir::where('pengajuan_id', $this->pengajuan_id)
                                            ->whereIn('status', ['disetujui_pembimbing', 'disahkan'])
                                            ->exists();

        if ($statusDisahkan) {
            session()->flash('error', 'Penilaian akhir sudah disahkan dan tidak dapat diubah');
            $this->dispatch('toast-error', message: 'Penilaian akhir sudah disahkan dan tidak dapat diubah');
            return;
        }

        ModelsPenilaianAkhir::updateOrCreate(
            [
                'user_id' => $this->user_id,
                'pengajuan_id' => $this->pengajuan_id,
            ],
            [
                'nilai_presensi' => $this->nilai_presensi,
                'nilai_tugas' => $this->nilai_tugas,
                'nilai_jurnal' => $this->nilai_jurnal,
                'nilai_komunikasi' => $this->nilai_komunikasi,
                'nilai_etika' => $this->nilai_etika,
                'total' => $this->total,
                'predikat' => $this->predikat,
                'status' => 'draft',
                'dinilai_oleh' => Auth::id(),
                'dinilai_at' => now(),
            ]
        );

        session()->flash('success', 'Penilaian akhir berhasil disimpan');
        $this->dispatch('toast-success', message: 'Penilaian akhir berhasil disimpan');

        $this->closeModal();
    }

    public function closeModal()
    {
        $this->reset([
            'isModal',
            'user_id',
            'pengajuan_id',
            'nilai_presensi',
            'nilai_tugas',
            'nilai_jurnal',
            'nilai_komunikasi',
            'nilai_etika',
            'total',
            'predikat',
        ]);
    }

    public function render()
    {
        $peserta = Pengajuan::with(['user.pesertaProfile', 'penilaianAkhir'])
            ->where('status', 'diterima')
            ->whereHas('unit', fn ($q) =>
                $q->where('pembimbing_id', Auth::id())
            )
            ->when($this->filterPeserta, fn ($q) =>
                $q->where('user_id', $this->filterPeserta)
            )
            ->get();

        return view('livewire.pembimbing.penilaian-akhir', compact('peserta'));
    }

    public function submitPembimbing($penilaianId)
    {
        $penilaian = ModelsPenilaianAkhir::findOrFail($penilaianId);

        if ($penilaian->status !== 'draft') {
            session()->flash('error', 'Penilaian sudah disubmit');
            $this->dispatch('toast-error', message: 'Penilaian sudah disubmit');
            return;
        }

        $ttdPembimbing = InstansiProfile::where('user_id', Auth::id())->first();

        if (!$ttdPembimbing || !$ttdPembimbing->ttd) {
            session()->flash('error', 'TTD pembimbing belum diunggah');
            $this->dispatch('toast-error', message: 'TTD pembimbing belum diunggah');
            return;
        }

        $penilaian->update([
            'status' => 'disetujui_pembimbing',
            'ttd_pembimbing' => $ttdPembimbing->ttd,
            ]);

            session()->flash('success', 'Penilaian berhasil disubmit ke lurah');
            $this->dispatch('toast-success', message: 'Penilaian berhasil disubmit ke lurah');
        }

}
