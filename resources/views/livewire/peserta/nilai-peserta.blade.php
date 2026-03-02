<div>

    <h1 class="text-2xl font-semibold text-white mb-6">
        Penilaian Akhir Saya
    </h1>

    @if (!$pengajuan)
        <div class="bg-zinc-800 border border-gray-700 rounded-lg p-6 text-gray-300">
            Anda belum memiliki pengajuan magang yang diterima.
        </div>
        @return
    @endif

    @if (!$penilaian)
        <div class="bg-zinc-800 border border-yellow-600 rounded-lg p-6 text-yellow-400">
            Penilaian akhir belum tersedia. Silakan tunggu pembimbing melakukan penilaian.
        </div>
        @return
    @endif

    <div class="bg-zinc-800 border border-gray-700 rounded-lg p-6 text-gray-200 space-y-4">

        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-400">Nilai Presensi</p>
                <p class="text-lg font-semibold">{{ number_format(optional($penilaian)->nilai_presensi ?? 0, 2) }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-400">Nilai Tugas</p>
                <p class="text-lg font-semibold">{{ number_format(optional($penilaian)->nilai_tugas ?? 0, 2) }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-400">Nilai Jurnal</p>
                <p class="text-lg font-semibold">{{ number_format(optional($penilaian)->nilai_jurnal ?? 0, 2) }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-400">Nilai Komunikasi</p>
                <p class="text-lg font-semibold">{{ number_format(optional($penilaian)->nilai_komunikasi ?? 0, 2) }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-400">Nilai Etika</p>
                <p class="text-lg font-semibold">{{ number_format(optional($penilaian)->nilai_etika ?? 0, 2) }}</p>
            </div>
        </div>

        <hr class="border-gray-600">

        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-400">Total Nilai</p>
                <p class="text-2xl font-bold text-green-400">
                    {{ number_format(optional($penilaian)->total ?? 0, 2) }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-400">Predikat</p>
                <p class="text-2xl font-bold text-blue-400">
                    {{ $penilaian->predikat ?? '-' }}
                </p>
            </div>
        </div>

        <hr class="border-gray-600">

        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-400">Status Penilaian</p>
                @if ($penilaian)
                    <span @class([
                        'capitalize font-semibold',
                        'text-yellow-400' => $penilaian->status === 'draft',
                        'text-blue-400' => $penilaian->status === 'disetujui_pembimbing',
                        'text-green-400' => $penilaian->status === 'disahkan',
                    ])>
                        {{ str_replace('_', ' ', $penilaian->status) }}
                    </span>
                @else
                    <span class="text-gray-400">Belum Dinilai</span>
                @endif
            </div>

            <div>
                <p class="text-gray-400">Dinilai Oleh</p>
                <p class="font-semibold">
                    {{ $penilaian->dinilaiOleh->instansiProfile->nama_lengkap ?? '-' }}
                </p>
            </div>
        </div>
        <div class="flex justify-end">
            @if ($penilaian && $penilaian->status === 'disahkan')
                <button wire:click="downloadPdf" wire:loading.attr="disabled"
                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700
               px-5 py-2 rounded-lg text-white text-sm font-semibold cursor-pointer">
                    Cetak Surat
                </button>
            @endif
        </div>

    </div>

</div>
