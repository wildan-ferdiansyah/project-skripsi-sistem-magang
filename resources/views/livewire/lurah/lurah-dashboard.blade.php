<div class="grid grid-cols-3 items-center gap-6">

    <div class="max-w-sm p-6 border rounded-lg shadow-sm bg-zinc-800 border-zinc-700">
        <div class="flex items-center gap-2">
            <x-heroicon-o-pencil-square class="w-7 h-7 text-yellow-400" />
            <h5 class="text-2xl font-semibold tracking-tight text-yellow-400">
                {{ $perluTandaTangan }}
            </h5>
        </div>

        <h5 class="mb-2 text-xl font-semibold tracking-tight text-white mt-3">
            Pengajuan Perlu Tanda Tangan
        </h5>
        <p class="mb-3 font-normal text-gray-400">
            Daftar pengajuan yang menunggu tanda tangan Lurah.
        </p>

        <a href="{{ route('lurah-verifikasi-pengajuan') }}"
            class="inline-flex font-medium items-center gap-2 text-yellow-400 hover:underline">
            Lihat Pengajuan
            <x-heroicon-o-arrow-top-right-on-square class="w-4 h-4" />
        </a>
    </div>

    <div class="max-w-sm p-6 border rounded-lg shadow-sm bg-zinc-800 border-zinc-700">
        <div class="flex items-center gap-2">
            <x-heroicon-o-document-check class="w-7 h-7 text-green-400" />
            <h5 class="text-2xl font-semibold tracking-tight text-green-400">
                {{ $sudahDitandatangani }}
            </h5>
        </div>

        <h5 class="mb-2 text-xl font-semibold tracking-tight text-white mt-3">
            Pengajuan Ditandatangani
        </h5>
        <p class="mb-3 font-normal text-gray-400">
            Total pengajuan yang telah selesai ditandatangani.
        </p>

        <a href="{{ route('lurah-verifikasi-pengajuan') }}"
            class="inline-flex font-medium items-center gap-2 text-green-400 hover:underline">
            Lihat Data
            <x-heroicon-o-arrow-top-right-on-square class="w-4 h-4" />
        </a>
    </div>

    <div class="max-w-sm p-6 border rounded-lg shadow-sm bg-zinc-800 border-zinc-700">
        <div class="flex items-center gap-2">
            <x-heroicon-o-calendar class="w-7 h-7 text-blue-400" />
            <h5 class="text-2xl font-semibold tracking-tight text-blue-400">
                {{ $pengajuanBulanIni }}
            </h5>
        </div>

        <h5 class="mb-2 text-xl font-semibold tracking-tight text-white mt-3">
            Pengajuan Bulan Ini
        </h5>
        <p class="mb-3 font-normal text-gray-400">
            Jumlah total pengajuan masuk pada bulan ini.
        </p>

        <a href="{{ route('lurah-verifikasi-pengajuan') }}"
            class="inline-flex font-medium items-center gap-2 text-blue-400 hover:underline">
            Lihat Detail
            <x-heroicon-o-arrow-top-right-on-square class="w-4 h-4" />
        </a>
    </div>
    <div class="max-w-sm p-6 border rounded-lg shadow-sm bg-zinc-800 border-zinc-700">
        <div class="flex items-center gap-2">
            <x-heroicon-o-users class="w-7 h-7 text-blue-400" />
            <h5 class="text-2xl font-semibold tracking-tight text-blue-400">
                {{ $pesertaAktif }}
            </h5>
        </div>

        <h5 class="mb-2 text-xl font-semibold tracking-tight text-white mt-3">
            Peserta Magang Aktif
        </h5>
        <p class="mb-3 font-normal text-gray-400">
            Daftar seluruh peserta magang yang sedang aktif.
        </p>

        <a href="{{ route('lurah-daftar-peserta') }}"
            class="inline-flex font-medium items-center gap-2 text-blue-400 hover:underline">
            Lihat Peserta
            <x-heroicon-o-arrow-top-right-on-square class="w-4 h-4" />
        </a>
    </div>


</div>
