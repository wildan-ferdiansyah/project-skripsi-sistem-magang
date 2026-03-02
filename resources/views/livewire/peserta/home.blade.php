<div class="flex gap-6">
    <div class="max-w-sm p-6 border rounded-lg shadow-sm bg-zinc-800 border-zinc-700">

        <div class="flex items-center gap-2">
            @if ($statusPengajuan == 'menunggu')
                <x-heroicon-o-clock class="w-7 h-7 text-yellow-400" />
            @elseif($statusPengajuan == 'verifikasi')
                <x-heroicon-o-adjustments-horizontal class="w-7 h-7 text-teal-400" />
            @elseif($statusPengajuan == 'diterima')
                <x-heroicon-o-check-circle class="w-7 h-7 text-green-400" />
            @elseif($statusPengajuan == 'ditolak')
                <x-heroicon-o-x-circle class="w-7 h-7 text-red-500" />
            @else
                <x-heroicon-o-document class="w-7 h-7 text-blue-400" />
            @endif

            <h5 class="text-2xl font-semibold tracking-tight text-white
            @class([
                'text-yellow-400' => $statusPengajuan == 'menunggu',
                'text-teal-400' => $statusPengajuan == 'verifikasi',
                'text-green-500' => $statusPengajuan == 'diterima',
                'text-red-500' => $statusPengajuan == 'ditolak',
                'text-blue-400' => !$statusPengajuan,
            ])
        ">
                {{ $statusPengajuan ? ucfirst($statusPengajuan) : 'Belum Mengajukan' }}
            </h5>
        </div>

        <h5 class="mb-2 text-2xl font-semibold tracking-tight text-white mt-3">
            Status Pengajuan Magang
        </h5>

        <p class="mb-3 font-normal text-gray-400 text-sm">
            @if ($statusPengajuan)
                @if ($statusPengajuan == 'menunggu')
                    Pengajuan Anda sedang menunggu diproses oleh sekretariat.
                @elseif($statusPengajuan == 'verifikasi')
                    Pengajuan sedang dalam verifikasi. Menunggu persetujuan Lurah.
                @elseif($statusPengajuan == 'diterima')
                    Pengajuan diterima. Silakan unduh surat balasan pada menu pengajuan.
                @elseif($statusPengajuan == 'ditolak')
                    Pengajuan ditolak. Silakan cek keterangan pada halaman pengajuan.
                @endif
            @else
                Anda belum melakukan pengajuan magang.
            @endif
        </p>

        @if ($statusPengajuan === 'diterima' && $pengajuanTerbaru && $pengajuanTerbaru->unit)
            <div class="mt-4 bg-zinc-700 p-4 rounded-lg text-sm">
                <p class="text-gray-300">Unit Penempatan:</p>
                <p class="font-semibold text-white">{{ $pengajuanTerbaru->unit->nama_unit }}</p>

                @if ($pengajuanTerbaru->unit->pembimbing)
                    <p class="text-gray-300 mt-3">Nama Pembimbing:</p>
                    <p class="font-semibold text-white">
                        {{ $pengajuanTerbaru->unit->pembimbing->instansiProfile->nama_lengkap }}
                    </p>
                @endif
            </div>
        @endif

        <a href="{{ route('peserta-pengajuan') }}"
            class="inline-flex mt-4 font-medium items-center gap-2 text-blue-600 hover:underline">
            Lihat Detail Pengajuan
            <x-heroicon-o-arrow-top-right-on-square class="w-4 h-4" />
        </a>
    </div>

    <div class="max-w-xl p-6 bg-zinc-800 rounded-lg shadow-sm">
        <a href="#">
            <h5 class="mb-2 text-2xl font-bold tracking-tight text-white">Panduan Penggunaan Sistem</h5>
        </a>
        <p class="mb-3 font-normal text-gray-300">1. Gunakan menu <b class="text-blue-400">profil saya</b> untuk melihat
            data diri dan melakukan pembaruan data.</p>
        <p class="mb-3 font-normal text-gray-300">2. Gunakan menu <b class="text-blue-400">pengajuan magang</b> untuk
            melakukan pengajuan dokumen magang.</p>
        <p class="mb-3 font-normal text-gray-300">Pengajuan hanya dapat dilakukan satu kali. Pengajuan dapat dilakukan
            kembali jika status pengajuan ditolak.</p>
    </div>
</div>
