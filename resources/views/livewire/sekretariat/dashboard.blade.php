<div class="flex  items-start gap-6">
    <div class="max-w-sm p-6 border rounded-lg shadow-sm bg-zinc-800 border-zinc-700">
        <h5 class="mb-2 text-xl font-semibold tracking-tight text-white mt-5">
            Statistik Pengajuan Magang
        </h5>
        <p class="mb-4 font-normal text-gray-400 text-sm">
            Rekap status pengajuan yang masuk di Kelurahan.
        </p>
        <!-- Header Angka + Icon -->
        <div class="flex flex-col gap-3">

            <!-- Pengajuan Menunggu -->
            <div class="flex items-center gap-2">
                <x-heroicon-o-clock class="w-6 h-6 text-yellow-400" />
                <h5 class="text-xl font-semibold tracking-tight text-yellow-400">
                    {{ $menunggu }}
                </h5>
                <span class="text-gray-300 text-sm">Menunggu</span>
            </div>

            <!-- Dalam Verifikasi -->
            <div class="flex items-center gap-2">
                <x-heroicon-o-adjustments-horizontal class="w-6 h-6 text-teal-400" />
                <h5 class="text-xl font-semibold tracking-tight text-teal-400">
                    {{ $verifikasi }}
                </h5>
                <span class="text-gray-300 text-sm">Dalam Verifikasi</span>
            </div>

            <!-- Ditolak -->
            <div class="flex items-center gap-2">
                <x-heroicon-o-x-circle class="w-6 h-6 text-red-500" />
                <h5 class="text-xl font-semibold tracking-tight text-red-500">
                    {{ $ditolak }}
                </h5>
                <span class="text-gray-300 text-sm">Ditolak</span>
            </div>

            <!-- Bulan Ini -->
            <div class="flex items-center gap-2">
                <x-heroicon-o-calendar class="w-6 h-6 text-blue-500" />
                <h5 class="text-xl font-semibold tracking-tight text-blue-500">
                    {{ $bulanIni }}
                </h5>
                <span class="text-gray-300 text-sm">Bulan Ini</span>
            </div>

        </div>


    </div>

    <div class="flex items-center justify-start gap-6">
        <div class="max-w-sm p-6 border rounded-lg shadow-sm bg-zinc-800 border-zinc-700">
            <div class="flex items-center gap-2">
                <x-heroicon-o-users class="w-7 h-7 text-blue-500" />
                <h5 class="text-2xl font-semibold tracking-tight text-blue-500">{{ $totalPetugas }}</h5>
            </div>

            <h5 class="mb-2 text-2xl font-semibold tracking-tight text-white mt-3">Data Internal Instansi</h5>
            <p class="mb-3 font-normal text-gray-400">Kelola Data Petugas Kelurahan</p>
            <a href="{{ route('sekretariat-kelola-petugas') }}"
                class="inline-flex font-medium items-center gap-2 text-blue-600 hover:underline">
                Lihat Data Petugas
                <x-heroicon-o-arrow-top-right-on-square class="w-4 h-4" />
            </a>
        </div>
        <div class="max-w-sm p-6 border rounded-lg shadow-sm bg-zinc-800 border-zinc-700">
            <div class="flex items-center gap-2">
                <x-heroicon-o-users class="w-7 h-7 text-blue-500" />
                <h5 class="text-2xl font-semibold tracking-tight text-blue-500">{{ $totalUnit }}</h5>
            </div>

            <h5 class="mb-2 text-2xl font-semibold tracking-tight text-white mt-3">Data Unit</h5>
            <p class="mb-3 font-normal text-gray-400">Kelola Data Unit Kelurahan</p>
            <a href="{{ route('sekretariat-kelola-unit') }}"
                class="inline-flex font-medium items-center gap-2 text-blue-600 hover:underline">
                Lihat Data Unit
                <x-heroicon-o-arrow-top-right-on-square class="w-4 h-4" />
            </a>
        </div>
    </div>



</div>
