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
